<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use App\Models\User;

use App\Models\Product;

use App\Models\Cart;

use App\Models\Order;

use App\Models\About;

use App\Models\Contact;

use App\Models\Testimonial;

use App\Models\Food;

use App\Models\Cloth;



class HomeController extends Controller
{
    public function index()
    {

        $product=Product::paginate(6);

        $food=Food::paginate(6);

        $cloth=Cloth::paginate(6);


        return view('home.userpage',compact('product','food','cloth'));
    }

    public function redirect()
    {
        $usertype=Auth::user()->usertype;

        if($usertype =='1')
        {
            $total_product=Product::all()->count();

            $total_food=Food::all()->count();

            $total_order=Order::all()->count();

            $total_user=User::all()->count();

            $total_contact=Contact::all()->count();

            $order=Order::all();

            $total_revenue=0;

            foreach($order as $order)
            {
                $total_revenue=$total_revenue + $order->price;
            }

            $total_delivered=Order::where('delivery_status','=','delivered')->get()->count();

            $total_processing=Order::where('delivery_status','=','processing')->get()->count();

            return view('admin.home',compact('total_product','total_food','total_contact','total_order','total_user','total_revenue','total_delivered','total_processing'));
        }

        else
        {
            
            $product=Product::paginate(6);

            $food=Food::paginate(6);

            $cloth=Cloth::paginate(6);



            return view('home.userpage',compact('product','food','cloth'));
        }
    }


        public function product_details($id)
    {
        $product=product::find($id);

         $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.product_details',compact('product','testimonial'));

    }

public function add_cart(Request $request, $id)
{
    return $this->addToCart($request, $id, 'product');
}

public function add_food_cart(Request $request, $id)
{
    return $this->addToCart($request, $id, 'food');
}

public function add_cloth_cart(Request $request, $id)
{
    return $this->addToCart($request, $id, 'cloth');
}

private function addToCart(Request $request, $id, string $type)
{
    if (!Auth::check()) {
        return redirect('login');
    }

    $request->validate([
        'quantity' => ['required', 'integer', 'min:1', 'max:100'],
    ]);

    $models = [
        'product' => \App\Models\Product::class,
        'food'    => \App\Models\Food::class,
        'cloth'   => \App\Models\Cloth::class,
    ];

    abort_unless(isset($models[$type]), 404);

    $user = Auth::user();
    $item = $models[$type]::findOrFail($id);

    $idColumn    = $type . '_id';
    $titleColumn = $type . '_title';

    $unitPrice = $item->discount_price != null ? $item->discount_price : $item->price;

    $cart = Cart::where($idColumn, $item->id)
                ->where('user_id', $user->id)
                ->first();

    if ($cart) {
        $cart->quantity += $request->quantity;
    } else {
        $cart = new Cart;
        $cart->name         = $user->name;
        $cart->email        = $user->email;
        $cart->phone        = $user->phone;
        $cart->address      = $user->address;
        $cart->user_id      = $user->id;
        $cart->$idColumn    = $item->id;
        $cart->$titleColumn = $item->title;
        $cart->image        = $item->image;
        $cart->quantity     = $request->quantity;
    }

    $cart->price = $unitPrice * $cart->quantity;
    $cart->save();

    return redirect()->back()->with('message', ucfirst($type) . ' added successfully to the cart');
}

    public function show_cart()
    {
        if(Auth::id())
        {

            $id=Auth::user()->id;

            $cart=cart::where('user_id','=',$id)->get();

            return view('home.showcart',compact('cart'));
        }

        else
        {
            return redirect('login');
        }
    }

    
    public function remove_cart($id)
    {
        $cart=cart::find($id);

        $cart->delete();

        return redirect()->back();
    }

public function cash_order()
{
    $user  = Auth::user();
    $carts = Cart::where('user_id', $user->id)->get();

    if ($carts->isEmpty()) {
        return redirect()->back()->with('message', 'Your cart is empty.');
    }

    DB::transaction(function () use ($carts) {
        foreach ($carts as $item) {
            $order = new Order;

            $order->name          = $item->name;
            $order->email         = $item->email;
            $order->phone         = $item->phone;
            $order->address       = $item->address;
            $order->user_id       = $item->user_id;

            $order->product_id    = $item->product_id;
            $order->product_title = $item->product_title;
            $order->food_id       = $item->food_id;
            $order->food_title    = $item->food_title;
            $order->cloth_id      = $item->cloth_id;
            $order->cloth_title   = $item->cloth_title;

            $order->price         = $item->price;
            $order->quantity      = $item->quantity;
            $order->image         = $item->image;

            $order->payment_status  = 'pending';
            $order->delivery_status = 'pending';
            $order->save();

            $item->delete();
        }
    });

    return redirect()->back()->with('message', 'We have received your order. We will connect with you soon.');
}
    
    
    public function transfer()
    {
        if(Auth::id())
        {

            $id=Auth::user()->id;

            $cart=cart::where('user_id','=',$id)->get();

            return view('home.transfer_payment',compact('cart'));
        }

        else
        {
            return redirect('login');
        }
    }

    
    public Function show_order()
    {
        if(Auth::id())
        {
            $user=Auth::user();

            $userid=$user->id;

            $order=order::where('user_id','=',$userid)->get();

            return view('home.order',compact('order'));
        }

        else

        {
            return redirect('login');
        }
    }


    public function cancel_order($id)
{
    $order = Order::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->firstOrFail();

    if (in_array($order->delivery_status, ['pending', 'processing'])) {
        $order->delivery_status = 'You Canceled the order';
        $order->save();
    }

    return redirect()->back();
}



    
  //  public function cancel_order($id)
    //{
       // $order=order::find($id);

       // $order->delivery_status='You Canceled the order';

        //$order->save();

     //   return redirect()->back();
//    }

        public function product_search(Request $request)
    {

        $search_text=$request->search;

        $product=product::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.userpage',compact('product'));
    }

    public function products()
    {
        $product=Product::paginate(6);

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.all_product',compact('product','testimonial'));
    }

    
        public function search_product(Request $request)
    {

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        $search_text=$request->search;

        $product=product::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.all_product',compact('product','testimonial'));
    }

        public function about_us()
    {
        $about = About::all();
       

        return view('home.about_us',compact('about'));
    }



        public function testimonial_view()
    {
       $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.testimonial',compact('testimonial'));
    }


    public function create()
    {
        return view('home.contact_us');
    }

        public function store(Request $request)
    {
            //validate user input

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'subject_email' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

            // Save the validated data
            Contact::create($validated);

            // Redirect with a success message
            return redirect()->route('contact.create')->with('success','Your message has been sent successfully!');
    }



    
        public function food_details($id)
    {
        $food=Food::find($id);

         $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.food_iteams.food_details',compact('food','testimonial'));

        return redirect()->back()->with('message','Food Added Successfully on the Cart Box');
    }

        public function food_search(Request $request)
    {

        $search_text=$request->search;

        $food=Food::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.userpage',compact('food'));
    }

    public function foods()
    {
        $food=Food::paginate(6);

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.food_iteams.all_food',compact('food','testimonial'));
    }

    
        public function search_food(Request $request)
    {

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        $search_text=$request->search;

        $food=Food::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.food_iteams.all_food',compact('food','testimonial'));
    }


        public function cloth_details($id)
    {
        $cloth=Cloth::find($id);

         $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.cloth_iteams.cloth_details',compact('cloth','testimonial'));

        return redirect()->back()->with('message','Cloth Added Successfully on the Cart Box');
    }

        public function cloth_search(Request $request)
    {

        $search_text=$request->search;

        $cloth=Cloth::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.userpage',compact('cloth'));
    }

    public function cloths()
    {
        $cloth=Cloth::paginate(6);

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        return view('home.cloth_iteams.all_cloth',compact('cloth','testimonial'));
    }

    
        public function search_cloth(Request $request)
    {

        $testimonial = Testimonial::orderBy('id', 'desc')->paginate(1)->withQueryString();

        $search_text=$request->search;

        $cloth=Cloth::where('title','LIKE',"%$search_text%")->orwhere('catagory','LIKE',"%$search_text%")->paginate(6);

        return view('home.cloth_iteams.all_cloth',compact('cloth','testimonial'));
    }





}
