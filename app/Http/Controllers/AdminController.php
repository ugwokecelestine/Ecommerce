<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\Catagory;

use App\Models\Product;

use App\Models\Order;

use App\Models\About;

use App\Models\Testimonial;

use App\Models\Contact;

use App\Models\User;

use App\Models\Food;

use App\Models\Cloth;

use App\Notifications\SendEmailNotification;

use Notification;


use Barryvdh\DomPDF\Facade\Pdf;

use DomPDF;




class AdminController extends Controller
{
    public function view_catagory()
    {
        if(Auth::id())
        {

        $data=Catagory::all();

        return view('admin.catagory',compact('data'));

        }

        else
        {
            return redirect('login');
        }

    }

    public function add_catagory(Request $request)
    {
        if(Auth::id())

        {
        $data=new Catagory;

        $data->catagory_name=$request->catagory;

        $data->save();

        return redirect()->back()->with('message','Catagory Added Successfully');
    
        }

        else

        {
            return redirect('login');
        }

            
    }


    public function delete_catagory($id)
    {
        if(Auth::id())
        {
                
        $data= Catagory::find($id);

        $data->delete();

        return redirect()->back()->with('message','Catagory Deleted Successfully');

        }

        else

        {
            return redirect('login');
        }
            
    }


    public function view_product()
    {
        if(Auth::id())
        {

        $catagory=catagory::all();

        return view('admin.product',compact('catagory'));
        }

         else
        {
            return redirect('login');
        }
            
    }




    public function add_product(Request $request)
    {
        if(Auth::id())
            {
                
        $product=new product;

        $product->title=$request->title;

        $product->description=$request->description;

        $product->price=$request->price;

        $product->quantity=$request->quantity;

        $product->discount_price=$request->discount_price;

        $product->catagory=$request->catagory;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('product',$imagename);

        $product->image=$imagename;

        $product->save();

        return redirect()->back()->with('message','Product Added Successfully');
        }

        else
        {
            return redirect('login');
        }
            
    }



    
    public function show_product()
    {
        if(Auth::id())
        {
        $products=Product::orderBy('id', 'desc')->paginate(4)->withQueryString();

        return view('admin.show_product',compact('products'));
        }

         else
        {
            return redirect('login');
        }
        
    
    }



    
    public function delete_product($id)
    {
        if(Auth::id())
            {
        $product=product::find($id);

        $product->delete();

        return redirect()->back()->with('message','Product Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }



    public function update_product($id)
    {
        if(Auth::id())
            {

        $product=product::find($id);

        $catagory=Catagory::all();

        return view('admin.update_product',compact('product','catagory'));
            }

            
         else
        {
            return redirect('login');
        }
        
    }


    
    public function edit_product(Request $request , $id)
    {
        if(Auth::id())

        {
        $product = product::find($id);

        $product->title=$request->title;

        $product->description=$request->description;

        $product->price=$request->price;

        $product->quantity=$request->quantity;

        $product->discount_price=$request->discount_price;

        $product->catagory=$request->catagory;

        $image=$request->image;

        if($image)
        {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $product->image=$imagename;
        }

        $product->save();

        return redirect()->back();
    }

         else
        {
            return redirect('login');
        }

    }
        

    
    public function update_product_confirm(Request $request, $id)
    {
        if(Auth::id())
        {

            $product=product::find($id);

            $product->title=$request->title;

            $product->description=$request->description;

            $product->price=$request->price;

            $product->discount_price=$request->discount_price;

            $product->catagory=$request->catagory;

            $product->quantity=$request->quantity;


            $image=$request->image;

            if($image)

            {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $product->image=$imagename;

            }

            $product->save();

            return redirect()->back()->with('message','product Updated Successfully');
        }

        else
        {
            return redirect('login');
        }


    }

        public function order()
    {
        if(Auth::id())

        {
        $orders=Order::orderBy('id', 'desc')->paginate(4)->withQueryString();

        return view('admin.order',compact('orders'));
    }

            else
        {
            return redirect('login');
        }

    }


   

    public function searchdata(Request $request)
    {

    if(Auth::id())
        {

        $query = Order::query();

    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('product_title', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%")
                ->orWhere('price', 'like', "%{$search}%")
                ->orWhere('payment_status', 'like', "%{$search}%");


        });
    }

    $orders = $query->orderBy('id', 'desc')
                    ->paginate(4)
                    ->withQueryString();

    return view('admin.order', compact('orders'));
        }

        else
        {
            return redirect('login');
        }


    }
        //payment_received

        public function payment_received($id)
    {
        if(Auth::id())
        {
        $order=order::find($id);

        

        $order->payment_status='Paid';

        $order->save();

        return redirect()->back();
        }

        
        else
        {
            return redirect('login');
        }
    
    }
    
    
    public function delivered($id)
    {
        if(Auth::id())
        {
        $order=order::find($id);

        $order->delivery_status="Delivered";

        $order->save();

        return redirect()->back();
        }

        
        else
        {
            return redirect('login');
        }
    
    }



    public function print_pdf($id)
    {
        
    if(Auth::id())
        {
            
    $order=order::find($id);

    $pdf = Pdf::loadView('admin.invoice',compact('order'));

    return $pdf->download('invoice.pdf');

        }

           else
        {
            return redirect('login');
        }
        
    }



    public function send_email($id)
    {
        if(Auth::id())
            {
                
        $order=order::find($id);

        return view('admin.email_info',compact('order'));
            }

        else

        {
            return redirect('login');
        }
    
    }

            
    public function delete_order($id)
    {
        if(Auth::id())
            {
        $order=order::find($id);

        $order->delete();

        return redirect()->back()->with('message','Order Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }


    
    public function send_user_email(Request $request , $id)
    {

    if(Auth::id())

        {
            $order=order::find($id);

        $details = [

            'greeting' => $request->greeting,

            'firstline' => $request->firstline,

            'body' => $request->body,

            'button' => $request->button,

            'url' => $request->url,

            'lastline' => $request->lastline,

        ];
    
        Notification::send($order,new SendEmailNotification($details));

        return redirect()->back();
    }

    
        {
            return redirect('login');
        }

    }

 
    public function view_about()
    {
        if(Auth::id())
        {


        return view('admin.about page.create_about');
        }

         else
        {
            return redirect('login');
        }
            
    }

    
    public function add_about(Request $request)
    {
        if(Auth::id())
            {

        $about = new About;

        $about->about_title = $request->about_title;

        $about->description = $request->description;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('about',$imagename);

        $about->image=$imagename;

        $about->save();

        return redirect()->back()->with('message','About Page Add Successfully');
        }

        else
        {
            return redirect('login');
        }
            
    }


        public function show_about()
    {
        if(Auth::id())
        {
            $abouts = About::all();

        return view('admin.about page.show_about',compact('abouts'));
        }

         else
        {
            return redirect('login');
        }
        
    
    }

    
    public function delete_about($id)
    {
        if(Auth::id())
            {
        $about=About::find($id);

        $about->delete();

        return redirect()->back()->with('message','About us Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }

    
    public function update_about($id)
    {
        if(Auth::id())
            {

        $about=About::find($id);


        return view('admin.about page.update_about',compact('about'));
            }

            
         else
        {
            return redirect('login');
        }
        
    }

      
    public function edit_about(Request $request , $id)
    {
        if(Auth::id())

        {
        $about = About::find($id);

        $about->about_title=$request->about_title;

        $about->description=$request->description;


        $image=$request->image;

        if($image)
        {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('about',$imagename);

            $product->image=$imagename;
        }

        $product->save();

        return redirect()->back();
    }

         else
        {
            return redirect('login');
        }

    }

        
    public function update_about_confirm(Request $request, $id)
    {
        if(Auth::id())
        {

            $about=About::find($id);

            $about->about_title=$request->about_title;

            $about->description=$request->description;


            $image=$request->image;

            if($image)

            {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('about',$imagename);

            $about->image=$imagename;

            }

            $about->save();

            return redirect()->back()->with('message','About Updated Successfully');
        }

        else
        {
            return redirect('login');
        }


    }


     
    public function view_testimonial()
    {
        if(Auth::id())
        {


        return view('admin.testimonial page.create_testimonial');
        }

         else
        {
            return redirect('login');
        }
            
    }

    
    public function add_testimonial(Request $request)
    {
        if(Auth::id())
            {

        $testimonial = new Testimonial;

        $testimonial->name = $request->name;

        $testimonial->title = $request->title;

        $testimonial->description = $request->description;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('testimonial',$imagename);

        $testimonial->image=$imagename;

        $testimonial->save();

        return redirect()->back()->with('message','Testimonial Page Add Successfully');
        }

        else
        {
            return redirect('login');
        }
            
    }

    
    
    public function show_testimonial()
    {
        if(Auth::id())
        {
        $testimonials=Testimonial::orderBy('id', 'desc')->paginate(5)->withQueryString();

        return view('admin.testimonial page.show_testimonial',compact('testimonials'));
        }

         else
        {
            return redirect('login');
        }
        
    
    }
         public function delete_testimonial($id)
    {
        if(Auth::id())
            {
        $testimonial=Testimonial::find($id);

        $testimonial->delete();

        return redirect()->back()->with('message','Testimonial Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }

        
    public function update_testimonial($id)
    {
        if(Auth::id())
            {

        $testimonial=Testimonial::find($id);


        return view('admin.testimonial page.update_testimonial',compact('testimonial'));
            }

            
         else
        {
            return redirect('login');
        }
        
    }

      
    public function edit_testimonial(Request $request , $id)
    {
        if(Auth::id())

        {
        $testimonial = Testimonial::find($id);

        $testimonial->name=$request->name;

        $testimonial->title=$request->title;

        $testimonial->description=$request->description;


        $image=$request->image;

        if($image)
        {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('testimonial',$imagename);

            $testimonial->image=$imagename;
        }

        $testimonial->save();

        return redirect()->back();
    }

         else
        {
            return redirect('login');
        }

    }

        
    public function update_testimonial_confirm(Request $request, $id)
    {
        if(Auth::id())
        {

            $testimonial=Testimonial::find($id);

            $testimonial->name=$request->name;

            $testimonial->title=$request->title;

            $testimonial->description=$request->description;


            $image=$request->image;

            if($image)

            {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('testimonial',$imagename);

            $testimonial->image=$imagename;

            }

            $testimonial->save();

            return redirect()->back()->with('message','Testimonial Updated Successfully');
        }

        else
        {
            return redirect('login');
        }

    }



    public function contacts_mail()
    {
        if(Auth::id())

        {
        $contacts=Contact::orderBy('id', 'desc')->paginate(4)->withQueryString();

        return view('admin.email.gomail', compact('contacts'));
    }

            else
        {
            return redirect('login');
        }

    }
    
    
    public function searchdatas(Request $request)
    {

    if(Auth::id())
        {

        $query = Contact::query();

    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        


        });
    }

    $contacts = $query->orderBy('id', 'desc')
                    ->paginate(4)
                    ->withQueryString();

    return view('admin.email.gomail', compact('contacts'));
        }

        else
        {
            return redirect('login');
        }


    }

        public function delete_gomail($id)
    {
        if(Auth::id())
            {
        $contact=Contact::find($id);

        $contact->delete();

        return redirect()->back()->with('message','Received Mail Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }
    
    public function reply_email($id)
    {
        if(Auth::id())
            {
                
        $contact=Contact::find($id);

        return view('admin.email.reply',compact('contact'));
            }

        else

        {
            return redirect('login');
        }
    
    }
    
 public function users_mail()
    {
        if(Auth::id())

        {
        $users=User::orderBy('id', 'desc')->paginate(8)->withQueryString();

        return view('admin.email.site_user', compact('users'));
    }

            else
        {
            return redirect('login');
        }

    }

       
    public function searchusers(Request $request)
    {

    if(Auth::id())
        {

        $query = User::query();

    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                 ->orWhere('address', 'like', "%{$search}%");
        


        });
    }

    $users = $query->orderBy('id', 'desc')
                    ->paginate(4)
                    ->withQueryString();

    return view('admin.email.site_user', compact('users'));
        }

        else
        {
            return redirect('login');
        }


    }

    
        public function delete_user($id)
    {
        if(Auth::id())
            {
        $user=User::find($id);

        $user->delete();

        return redirect()->back()->with('message','Registered User Deleted Successfully From your database');

            }
                
         else
        {
            return redirect('login');
        }
        
    }

        public function reply_useremail($id)
    {
        if(Auth::id())
            {
                
        $user=User::find($id);

        return view('admin.email.user_email',compact('user'));
            }

        else

        {
            return redirect('login');
        }
    
    }

    public function markAsPaid(Order $order)
{
    Order::where('paystack_reference', $order->paystack_reference)
        ->where('payment_status', 'pending')
        ->update(['payment_status' => 'paid']);

    return back()->with('success', 'Payment confirmed.');
}



    public function view_food()
    {
        if(Auth::id())
        {

        $catagory=catagory::all();

        return view('admin.food iteams.food',compact('catagory'));
        }

         else
        {
            return redirect('login');
        }
            
    }

    public function add_food(Request $request)
    {
        if(Auth::id())
            {
                
        $food=new Food;

        $food->title=$request->title;

        $food->description=$request->description;

        $food->price=$request->price;

        $food->quantity=$request->quantity;

        $food->discount_price=$request->discount_price;

        $food->catagory=$request->catagory;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('product',$imagename);

        $food->image=$imagename;

        $food->save();

        return redirect()->back()->with('message','Food Added Successfully');
        }

        else
        {
            return redirect('login');
        }
            
    }

    public function show_food()
    {
        if(Auth::id())
        {
        $foods=Food::orderBy('id', 'desc')->paginate(4)->withQueryString();

        return view('admin.food iteams.show_food',compact('foods'));
        }

         else
        {
            return redirect('login');
        }
        
    
    }

    public function delete_food ($id)
    {
        if(Auth::id())
            {
        $food=Food::find($id);

        $food->delete();

        return redirect()->back()->with('message','Food Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }

    
    public function update_food($id)
    {
        if(Auth::id())
            {

        $food=Food::find($id);

        $catagory=Catagory::all();

        return view('admin.food iteams.update_food',compact('food','catagory'));
            }

            
         else
        {
            return redirect('login');
        }
        
    }


    
    public function edit_food(Request $request , $id)
    {
        if(Auth::id())

        {
        $food = Food::find($id);

        $food->title=$request->title;

        $food->description=$request->description;

        $food->price=$request->price;

        $food->quantity=$request->quantity;

        $food->discount_price=$request->discount_price;

        $food->catagory=$request->catagory;

        $image=$request->image;

        if($image)
        {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $food->image=$imagename;
        }

        $food->save();

        return redirect()->back();
    }

         else
        {
            return redirect('login');
        }

    }
    
    public function update_food_confirm(Request $request, $id)
    {
        if(Auth::id())
        {

            $food= Food::find($id);

            $food->title=$request->title;

            $food->description=$request->description;

            $food->price=$request->price;

            $food->discount_price=$request->discount_price;

            $food->catagory=$request->catagory;

            $food->quantity=$request->quantity;


            $image=$request->image;

            if($image)

            {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $food->image=$imagename;

            }

            $food->save();

            return redirect()->back()->with('message','Food Updated Successfully');
        }

        else
        {
            return redirect('login');
        }


    }

    
    public function view_cloth()
    {
        if(Auth::id())
        {

        $catagory=catagory::all();

        return view('admin.clothing.cloth',compact('catagory'));
        }

         else
        {
            return redirect('login');
        }
            
    }

    public function add_cloth(Request $request)
    {
        if(Auth::id())
            {
                
        $cloth=new Cloth;

        $cloth->title=$request->title;

        $cloth->description=$request->description;

        $cloth->price=$request->price;

        $cloth->quantity=$request->quantity;

        $cloth->discount_price=$request->discount_price;

        $cloth->catagory=$request->catagory;

        $image=$request->image;

        $imagename=time().'.'.$image->getClientOriginalExtension();

        $request->image->move('product',$imagename);

        $cloth->image=$imagename;

        $cloth->save();

        return redirect()->back()->with('message','Cloth Added Successfully');
        }

        else
        {
            return redirect('login');
        }
            
    }


    
    public function show_cloth()
    {
        if(Auth::id())
        {
        $cloths=Cloth::orderBy('id', 'desc')->paginate(4)->withQueryString();

        return view('admin.clothing.show_cloth',compact('cloths'));
        }

         else
        {
            return redirect('login');
        }
        
    }

    
    public function delete_cloth ($id)
    {
        if(Auth::id())
            {
        $cloth=Cloth::find($id);

        $cloth->delete();

        return redirect()->back()->with('message','Cloth Deleted Successfully');

            }
                
         else
        {
            return redirect('login');
        }
        
    }

    
    public function update_cloth($id)
    {
        if(Auth::id())
            {

        $cloth=Cloth::find($id);

        $catagory=Catagory::all();

        return view('admin.clothing.update_cloth',compact('cloth','catagory'));
            }

            
         else
        {
            return redirect('login');
        }
        
    }


    
    public function edit_cloth(Request $request , $id)
    {
        if(Auth::id())

        {
        $cloth=Cloth::find($id);

        $cloth->title=$request->title;

        $cloth->description=$request->description;

        $cloth->price=$request->price;

        $cloth->quantity=$request->quantity;

        $cloth->discount_price=$request->discount_price;

        $cloth->catagory=$request->catagory;

        $image=$request->image;

        if($image)
        {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $cloth->image=$imagename;
        }

        $cloth->save();

        return redirect()->back();
    }

         else
        {
            return redirect('login');
        }

    }
    
    public function update_cloth_confirm(Request $request, $id)
    {
        if(Auth::id())
        {

            $cloth=Cloth::find($id);

            $cloth->title=$request->title;

            $cloth->description=$request->description;

            $cloth->price=$request->price;

            $cloth->discount_price=$request->discount_price;

            $cloth->catagory=$request->catagory;

            $cloth->quantity=$request->quantity;


            $image=$request->image;

            if($image)

            {

            $imagename=time().'.'.$image->getClientOriginalExtension();

            $request->image->move('product',$imagename);

            $cloth->image=$imagename;

            }

            $cloth->save();

            return redirect()->back()->with('message','Cloth Updated Successfully');
        }

        else
        {
            return redirect('login');
        }


    }





}
