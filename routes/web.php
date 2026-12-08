<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\AdminController;

use App\Http\Controllers\PaystackController;



Route::get('/',[HomeController::class, 'index'])->name('index');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});


Route::get('/redirect',[HomeController::class, 'redirect'])->name('redirect')->middleware('auth','verified');

Route::get('/view_catagory',[AdminController::class,'view_catagory'])->name('view_catagory');

Route::post('/add_catagory',[AdminController::class,'add_catagory'])->name('add_catagory');

Route::get('/delete_catagory/{id}',[AdminController::class,'delete_catagory'])->name('delete_catagory');

Route::get('/view_product',[AdminController::class,'view_product'])->name('view_product');

Route::post('/add_product',[AdminController::class,'add_product'])->name('add_product');

Route::get('/show_product',[AdminController::class,'show_product'])->name('show_product');

Route::get('/delete_product/{id}',[AdminController::class,'delete_product'])->name('delete_product');

Route::get('/update_product/{id}',[AdminController::class,'update_product'])->name('update_product');

Route::post('/edit_product/{id}',[AdminController::class,'edit_product'])->name('edit_product');

Route::post('/update_product_confirm/{id}',[AdminController::class,'update_product_confirm'])->name('update_product_confirm');

Route::get('/order',[AdminController::class,'order'])->name('order');

Route::get('/payment_received/{id}',[AdminController::class,'payment_received'])->name('payment_received');

Route::get('/delivered/{id}',[AdminController::class,'delivered'])->name('delivered');

Route::get('/search',[AdminController::class,'searchdata'])->name('search');

Route::get('/print_pdf/{id}',[AdminController::class,'print_pdf'])->name('print_pdf');

Route::get('/send_email/{id}',[AdminController::class,'send_email'])->name('send_email');

Route::post('/send_user_email/{id}',[AdminController::class,'send_user_email'])->name('send_user_email');

Route::get('/view_about',[AdminController::class,'view_about'])->name('view_about');

Route::post('/add_about',[AdminController::class,'add_about'])->name('add_about');

Route::get('/show_about',[AdminController::class,'show_about'])->name('show_about');

Route::get('/delete_about/{id}',[AdminController::class,'delete_about'])->name('delete_about');

Route::get('/update_about/{id}',[AdminController::class,'update_about'])->name('update_about');

Route::post('/edit_about/{id}',[AdminController::class,'edit_about'])->name('edit_about');

Route::post('/update_about_confirm/{id}',[AdminController::class,'update_about_confirm'])->name('update_about_confirm');

Route::get('/view_testimonial',[AdminController::class,'view_testimonial'])->name('view_testimonial');

Route::post('/add_testimonial',[AdminController::class,'add_testimonial'])->name('add_testimonial');

Route::get('/show_testimonial',[AdminController::class,'show_testimonial'])->name('show_testimonial');

Route::get('/delete_testimonial/{id}',[AdminController::class,'delete_testimonial'])->name('delete_testimonial');

Route::get('/update_testimonial/{id}',[AdminController::class,'update_testimonial'])->name('update_testimonial');

Route::post('/edit_testimonial/{id}',[AdminController::class,'edit_testimonial'])->name('edit_testimonial');

Route::post('/update_testimonial_confirm/{id}',[AdminController::class,'update_testimonial_confirm'])->name('update_testimonial_confirm');

Route::get('/delete_order/{id}',[AdminController::class,'delete_order'])->name('delete_order');

Route::get('/search_mail',[AdminController::class,'searchdatas'])->name('search_mail');

Route::get('/contacts_mail',[AdminController::class,'contacts_mail'])->name('contacts_mail');

Route::get('/delete_gomail/{id}',[AdminController::class,'delete_gomail'])->name('delete_gomail');

Route::get('/reply_email/{id}',[AdminController::class,'reply_email'])->name('reply_email');

Route::get('/users_mail',[AdminController::class,'users_mail'])->name('users_mail');

Route::get('/search_users',[AdminController::class,'searchusers'])->name('search_users');

Route::get('/delete_user/{id}',[AdminController::class,'delete_user'])->name('delete_user');

Route::get('/reply_useremail/{id}',[AdminController::class,'reply_useremail'])->name('reply_useremail');

Route::get('/view_food',[AdminController::class,'view_food'])->name('view_food');

Route::post('/add_food',[AdminController::class,'add_food'])->name('add_food');

Route::get('/show_food',[AdminController::class,'show_food'])->name('show_food');

Route::get('/delete_food/{id}',[AdminController::class,'delete_food'])->name('delete_food');

Route::get('/update_food/{id}',[AdminController::class,'update_food'])->name('update_food');

Route::post('/edit_food/{id}',[AdminController::class,'edit_food'])->name('edit_food');

Route::post('/update_food_confirm/{id}',[AdminController::class,'update_food_confirm'])->name('update_food_confirm');

Route::get('/view_cloth',[AdminController::class,'view_cloth'])->name('view_cloth');

Route::post('/add_cloth',[AdminController::class,'add_cloth'])->name('add_cloth');

Route::get('/show_cloth',[AdminController::class,'show_cloth'])->name('show_cloth');

Route::get('/delete_cloth/{id}',[AdminController::class,'delete_cloth'])->name('delete_cloth');

Route::get('/update_cloth/{id}',[AdminController::class,'update_cloth'])->name('update_cloth');

Route::post('/edit_cloth/{id}',[AdminController::class,'edit_cloth'])->name('edit_cloth');

Route::post('/update_cloth_confirm/{id}',[AdminController::class,'update_cloth_confirm'])->name('update_cloth_confirm');






Route::get('/product_details/{id}',[HomeController::class,'product_details'])->name('product_details');



Route::post('/add_cart/{id}', [HomeController::class, 'add_cart'])->name('add_cart');

Route::post('/add_food_cart/{id}', [HomeController::class, 'add_food_cart'])->name('add_food_cart');

Route::post('/add_cloth_cart/{id}', [HomeController::class, 'add_cloth_cart'])->name('add_cloth_cart');

Route::get('/show_cart',[HomeController::class,'show_cart'])->name('show_cart');

Route::get('/remove_cart/{id}',[HomeController::class,'remove_cart'])->name('remove_cart');

Route::get('/cash_order',[HomeController::class,'cash_order'])->name('cash_order');

Route::get('/transfer',[HomeController::class,'transfer'])->name('transfer');

Route::get('/show_order',[HomeController::class,'show_order'])->name('show_order');

Route::get('/cancel_order/{id}',[HomeController::class,'cancel_order'])->name('cancel_order');

Route::get('/product_search',[HomeController::class,'product_search'])->name('product_search');

Route::get('/products',[HomeController::class,'products'])->name('products');

Route::get('/search_product',[HomeController::class,'search_product'])->name('search_product');

Route::get('/about_us',[HomeController::class,'about_us'])->name('about_us');

Route::get('/testimonial_view',[HomeController::class,'testimonial_view'])->name('testimonial_view');

Route::get('/contact',[HomeController::class,'create'])->name('contact.create');

Route::post('/contact',[HomeController::class,'store'])->name('contact.store');


Route::get('/food_details/{id}',[HomeController::class,'food_details'])->name('food_details');

Route::get('/food_search',[HomeController::class,'food_search'])->name('food_search');

Route::get('/foods',[HomeController::class,'foods'])->name('foods');

Route::get('/search_food',[HomeController::class,'search_food'])->name('search_food');


Route::get('/cloth_details/{id}',[HomeController::class,'cloth_details'])->name('cloth_details');

Route::get('/cloth_search',[HomeController::class,'cloth_search'])->name('cloth_search');

Route::get('/cloths',[HomeController::class,'cloths'])->name('cloths');

Route::get('/search_cloth',[HomeController::class,'search_cloth'])->name('search_cloth');



// Paystack Route Part


// Start payment: the customer must be logged in.
Route::post('/paystack/pay', [
    PaystackController::class,
    'redirectToPaystack',
])->middleware('auth')->name('paystack.pay');

// Paystack returns the customer here after checkout.
// Keep this route outside the auth middleware group.
Route::get('/paystack/callback', [
    PaystackController::class,
    'handleCallback',
])->name('paystack.callback');

// Payment success page.
Route::get('/payment/success', function () {
    return view('payment.success');
})->name('payment.success');


            //Webhook Route Part

Route::post('/paystack/webhook', [
    PaystackController::class,
    'webhook',
])->name('paystack.webhook');