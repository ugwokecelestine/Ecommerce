<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PaystackController extends Controller
{
    /**
     * Cart.price is the LINE TOTAL in naira (already includes quantity).
     */
    public function redirectToPaystack()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please log in to continue.');
        }

        $carts = Cart::where('user_id', $user->id)->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        try {
            $totalKobo = $this->calculateTotalKobo($carts);
        } catch (Throwable $e) {
            return back()->with('error', 'An item in your cart has invalid pricing.');
        }

        if ($totalKobo < 1) {
            return back()->with('error', 'The payment amount must be greater than zero.');
        }

        $secretKey = config('services.paystack.secret_key');
        $baseUrl = rtrim(
            config('services.paystack.payment_url', 'https://api.paystack.co'),
            '/'
        );

        if (empty($secretKey)) {
            Log::error('Paystack secret key is missing.');

            return back()->with('error', 'Payment configuration is incomplete. Please contact support.');
        }

        $reference = 'ORDER_' . Str::uuid()->toString();

        try {
            Log::info('Initializing Paystack payment', [
                'reference'   => $reference,
                'user_id'     => $user->id,
                'amount_kobo' => $totalKobo,
            ]);

            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->timeout(30)
                ->post($baseUrl . '/transaction/initialize', [
                    'email'        => $user->email,
                    'amount'       => $totalKobo,
                    'currency'     => 'NGN',
                    'reference'    => $reference,
                    'callback_url' => route('paystack.callback'),
                    // Paystack stores this and returns it on verify.
                    //'channels'     => ['card', 'bank_transfer'],
                    'metadata'     => [
                        'user_id'  => $user->id,
                        'cart_ids' => $carts->pluck('id')->map(fn ($id) => (int) $id)->all(),
                    ],
                ]);

            if (
                !$response->successful() ||
                !$response->json('status') ||
                !$response->json('data.authorization_url')
            ) {
                Log::error('Paystack initialization failed', [
                    'reference'   => $reference,
                    'http_status' => $response->status(),
                    'response'    => $response->json(),
                ]);

                return back()->with('error', 'Unable to start payment. Please try again.');
            }

            return redirect()->away($response->json('data.authorization_url'));
        } catch (Throwable $e) {
            Log::error('Paystack initialization exception', [
                'reference' => $reference,
                'message'   => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while starting your payment.');
        }
    }

    /**
     * Customer is redirected back here by Paystack.
     */
    public function handleCallback(Request $request)
    {
        $reference = $request->query('reference');

        if (!is_string($reference) || $reference === '') {
            return redirect()->route('home.showcart')
                ->with('error', 'Payment reference is missing.');
        }

        $payment = $this->verifyWithPaystack($reference);

        if (!$payment) {
            return redirect()->route('home.showcart')
                ->with('error', 'We could not verify your payment. Please try again.');
        }

        if (
            ($payment['reference'] ?? null) !== $reference ||
            ($payment['status'] ?? null) !== 'success'
        ) {
            return redirect()->route('home.showcart')
                ->with('error', 'Payment was not successful.');
        }

        try {
            $result = $this->finalizeCheckout($reference, $payment);
        } catch (Throwable $e) {
            Log::error('Unable to create order from paid checkout', [
                'reference' => $reference,
                'message'   => $e->getMessage(),
            ]);

            return redirect()->route('home.showcart')
                ->with('error', 'Payment was received, but the order could not be saved. Please contact support.');
        }

        if (!in_array($result, ['created', 'exists'], true)) {
            return redirect()->route('home.showcart')
                ->with('error', 'Payment could not be matched to your cart. If you were charged, please contact support.');
        }

        return redirect()->route('payment.success', ['reference' => $reference]);
    }

    /**
     * Paystack webhook (backup in case the customer closes the browser).
     */
    public function webhook(Request $request)
    {
        $secretKey = config('services.paystack.secret_key');
        $signature = $request->header('x-paystack-signature');

        if (empty($secretKey) || !$signature) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $expectedSignature = hash_hmac('sha512', $request->getContent(), $secretKey);

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $event = $request->json()->all();

        if (($event['event'] ?? null) !== 'charge.success') {
            return response()->json(['received' => true]);
        }

        $reference = $event['data']['reference'] ?? null;

        if (!is_string($reference) || $reference === '') {
            return response()->json(['received' => true]);
        }

        $payment = $this->verifyWithPaystack($reference);

        if (!$payment) {
            return response()->json(['message' => 'Verification unavailable'], 500);
        }

        if (
            ($payment['reference'] ?? null) !== $reference ||
            ($payment['status'] ?? null) !== 'success'
        ) {
            return response()->json(['received' => true]);
        }

        try {
            $result = $this->finalizeCheckout($reference, $payment);

            if (!in_array($result, ['created', 'exists'], true)) {
                Log::warning('Paystack webhook could not match payment to cart', [
                    'reference' => $reference,
                    'result'    => $result,
                ]);
            }
        } catch (Throwable $e) {
            Log::error('Paystack webhook order creation failed', [
                'reference' => $reference,
                'message'   => $e->getMessage(),
            ]);

            // 500 makes Paystack retry later.
            return response()->json(['message' => 'Order creation failed'], 500);
        }

        return response()->json(['received' => true]);
    }

    /**
     * Move the paid carts into the orders table as "pending" (awaiting admin
     * confirmation) and clear those cart rows. Safe to call more than once.
     *
     * @return string created | exists | invalid_metadata | carts_missing | amount_mismatch
     */
    private function finalizeCheckout(string $reference, array $payment): string
    {
        $lock = Cache::lock('paystack-checkout:' . $reference, 20);

        try {
            $lock->block(10);
        } catch (LockTimeoutException $e) {
            throw new \RuntimeException('Could not acquire checkout lock.');
        }

        try {
            return DB::transaction(function () use ($reference, $payment) {
                // Already processed (by callback or webhook).
                if (Order::where('paystack_reference', $reference)->exists()) {
                    return 'exists';
                }

                $userId  = data_get($payment, 'metadata.user_id');
                $cartIds = data_get($payment, 'metadata.cart_ids');

                if (!is_numeric($userId) || !is_array($cartIds) || empty($cartIds)) {
                    return 'invalid_metadata';
                }

                $cartIds = array_map('intval', $cartIds);

                $carts = Cart::where('user_id', (int) $userId)
                    ->whereIn('id', $cartIds)
                    ->lockForUpdate()
                    ->get();

                if ($carts->count() !== count($cartIds)) {
                    return 'carts_missing';
                }

                if (!$this->paymentMatchesAmount($payment, $this->calculateTotalKobo($carts))) {
                    return 'amount_mismatch';
                }

                foreach ($carts as $cart) {
                    Order::create([
                        'name'               => $cart->name,
                        'email'              => $cart->email,
                        'phone'              => $cart->phone,
                        'address'            => $cart->address,
                        'user_id'            => $cart->user_id,
                        'product_title'      => $cart->product_title,
                        'quantity'           => $cart->quantity,
                        'price'              => $cart->price,
                        'image'              => $cart->image,
                        'product_id'         => $cart->product_id,
                        'payment_status'     => 'pending', // admin changes this to "paid"
                        'delivery_status'    => 'pending',
                        'paystack_reference' => $reference,
                    ]);
                }

                // Remove only the carts that were paid for.
                Cart::whereIn('id', $carts->pluck('id'))->delete();

                return 'created';
            });
        } finally {
            $lock->release();
        }
    }

    /**
     * Sum line totals (naira) and convert to kobo.
     */
    private function calculateTotalKobo($items): int
    {
        $totalKobo = 0;

        foreach ($items as $item) {
            if (
                !is_numeric($item->price) ||
                (float) $item->price < 0 ||
                !is_numeric($item->quantity) ||
                (int) $item->quantity < 1
            ) {
                throw new \RuntimeException('Invalid price or quantity.');
            }

            $totalKobo += (int) round((float) $item->price * 100);
        }

        return $totalKobo;
    }

    private function verifyWithPaystack(string $reference): ?array
    {
        $secretKey = config('services.paystack.secret_key');
        $baseUrl = rtrim(
            config('services.paystack.payment_url', 'https://api.paystack.co'),
            '/'
        );

        if (empty($secretKey)) {
            Log::error('Paystack secret key is missing during verification.');

            return null;
        }

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->timeout(30)
                ->get($baseUrl . '/transaction/verify/' . rawurlencode($reference));

            if (
                !$response->successful() ||
                !$response->json('status') ||
                !is_array($response->json('data'))
            ) {
                Log::error('Paystack verification request failed', [
                    'reference'   => $reference,
                    'http_status' => $response->status(),
                ]);

                return null;
            }

            return $response->json('data');
        } catch (Throwable $e) {
            Log::error('Paystack verification exception', [
                'reference' => $reference,
                'message'   => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function paymentMatchesAmount(array $payment, int $expectedKobo): bool
    {
        return ($payment['status'] ?? null) === 'success'
            && ($payment['currency'] ?? null) === 'NGN'
            && (int) ($payment['amount'] ?? 0) === $expectedKobo;
    }
}