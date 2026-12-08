<!DOCTYPE html>
<html>
   <head>
      <!-- Basic -->

      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <!-- Mobile Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <!-- Site Metas -->
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="/images/favicon.png" type="">
      <title>VitaWithMilia</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="{{asset('home/css/bootstrap.css')}}" />
      <!-- font awesome style -->
      <link href="{{asset('home/css/font-awesome.min.css')}}" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="{{asset('home/css/style.css')}}" rel="stylesheet" />
      <!-- responsive style -->
      <link href="{{asset('home/css/responsive.css')}}" rel="stylesheet" />

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
      integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
      crossorigin="anonymous" referrerpolicy="no-referrer">

      <style type="text/css">

        /* ---------- Container ---------- */
        .center
        {
            margin: auto;
            width: 90%;
            max-width: 1100px;
            text-align: center;
            padding: 30px 0;
        }

        /* Borders scoped to the cart table only */
        .cart_table
        {
            width: 100%;
            border-collapse: collapse;
        }

        .cart_table th,
        .cart_table td
        {
            border: 1px solid gray;
            padding: 10px;
            vertical-align: middle;
        }

        .th_deg
        {
            font-size: 22px;
            padding: 10px 8px;
            background: skyblue;
        }

        .img_deg
        {
            width: 140px;
            height: 140px;
            object-fit: cover;
        }

        .total_deg
        {
            font-size: 24px;
            padding: 30px 0;
        }

        /* ---------- Bank instructions box ---------- */
        .transfer_box
        {
            margin: 20px 0 0;
            padding: 30px 20px;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            border-radius: 6px;
        }

        .transfer_box h3
        {
            margin-top: 0;
            text-align: center;
        }

        .transfer_box .account_details
        {
            font-size: 22px;
            line-height: 1.7;
            padding: 10px 0 20px;
            word-break: break-word;
        }

        .transfer_box .transfer_actions .btn
        {
            margin: 6px;
        }

        /* ---------- Tablets ---------- */
        @media (max-width: 991px)
        {
            .center { width: 95%; }
            .cart_table th, .cart_table td { font-size: 14px; padding: 8px; }
            .th_deg { font-size: 16px; }
            .img_deg { width: 100px; height: 100px; }
            .total_deg { font-size: 20px; }
        }

        /* ---------- Phones: each cart row becomes a card ---------- */
        @media (max-width: 575px)
        {
            .center { width: 100%; padding: 20px 12px; }

            .cart_table,
            .cart_table tbody,
            .cart_table tr,
            .cart_table td
            {
                display: block;
                width: 100%;
            }

            .cart_table thead { display: none; }

            .cart_table tr
            {
                margin-bottom: 18px;
                border: 1px solid gray;
                border-radius: 6px;
                overflow: hidden;
                background: #fff;
            }

            .cart_table td
            {
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                border: none;
                border-bottom: 1px solid #ddd;
                padding: 10px 12px;
            }

            .cart_table td:last-child { border-bottom: none; }

            .cart_table td::before
            {
                content: attr(data-label);
                font-weight: bold;
                text-align: left;
                margin-right: 12px;
            }

            .img_deg { width: 90px; height: 90px; }

            .total_deg { font-size: 18px; padding: 15px 0; }

            .transfer_box { padding: 20px 12px; }

            .transfer_box .account_details { font-size: 18px; }

            .transfer_box .transfer_actions .btn
            {
                display: block;
                width: 100%;
                max-width: 320px;
                margin: 10px auto;
            }
        }

    </style>
   </head>
   <body>
      <div class="hero_area">
         <!-- header section strats -->
        @include('home.header')
         <!-- end header section -->
         <!-- slider section -->

       <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Pay By Bank Transfer</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->

      <!-- why section -->
      <!-- end why section -->



      @if(session()->has('message'))

      <div class="alert alert-success">

          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

          {{session()->get('message')}}

      </div>


      @endif

      <div class="center">

        <table class="cart_table">
            <thead>
                <tr>
                    <th class="th_deg">Iteams</th>
                    <th class="th_deg">Product Quantity</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php $totalprice=0; ?>

            @foreach($cart as $item)

            <tr>

                <td data-label="Product">{{$item->product_title ?? $item->food_title ?? $item->cloth_title}}</td>
                <td data-label="Quantity">{{$item->quantity}}</td>
                <td data-label="Price">#{{$item->price}}</td>
                <td data-label="Image"><img class="img_deg" src="/product/{{$item->image}}" alt="{{$item->product_title}}"></td>
                <td data-label="Action"><a class="btn btn-danger" onclick="return confirm('Are You Sure To Remove This Product')" href="{{ route('remove_cart',$item->id) }}">Remove Product</a></td>

            </tr>

            <?php $totalprice=$totalprice + $item->price ?>

            @endforeach

            </tbody>

        </table>

        <div>
            <h1 class="total_deg">Total Price : #{{$totalprice}}</h1>
        </div>

        <!-- Bank transfer instructions -->
        <div class="transfer_box">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-8 mx-auto">

                    <h3>Bank Transfer Instructions</h3>

                    <p style="text-align: center;">
                        Please transfer the total amount to the following bank account.
                        <br>
                        <strong>Important:</strong> Please mention your Order ID in the payment reference 
                        and send your tranfer receipt to this WhatsApp line: 08037418543.
                        
                    </p>

                    <p style="text-align: center;">Here are the account details to pay to:</p>

                    <h2 class="account_details">
                        Account Name: Emilia C. Ani
                        <br>
                        Account Number: 8037418543
                        <br>
                        Bank Name: Palmpay
                    </h2>

                    <div class="transfer_actions">
                        <a href="{{route('cash_order')}}" class="btn btn-danger">Pay By Transfer</a>

                        <a href="{{route('products')}}" class="btn btn-danger">Click here to continue shopping</a>
                    </div>

                </div>
            </div>
        </div>

      </div>
      <!-- arrival section -->

      <!-- end arrival section -->

      <!-- footer start -->
      @include('home.footer')
      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto"> Copyright © vitawithmilia 2026 Build By <a href="https://ugwokecelestine.github.io/portfolio.github.io/">Engr.Ugwoke Onyedikachi.C.</a><br>

           <a href="https://" target="_blank"></a>

         </p>
      </div>

          <script>
        document.addEventListener("DOMContentLoaded", function(event) {
            var scrollpos = localStorage.getItem('scrollpos');
            if (scrollpos) window.scrollTo(0, scrollpos);
        });

        window.onbeforeunload = function(e) {
            localStorage.setItem('scrollpos', window.scrollY);
        };
    </script>

      <!-- jQery -->
      <script src="{{asset('home/js/jquery-3.4.1.min.js')}}"></script>
      <!-- popper js -->
      <script src="{{asset('home/js/popper.min.js')}}"></script>
      <!-- bootstrap js -->
      <script src="{{asset('home/js/bootstrap.js')}}"></script>
      <!-- custom js -->
      <script src="{{asset('home/js/custom.js')}}"></script>
   </body>
</html>