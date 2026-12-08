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

        /* ---------- Cart container ---------- */
        .center
        {
            margin: auto;
            width: 90%;
            max-width: 1100px;
            text-align: center;
            padding: 30px 0;
        }

        /* Borders scoped to the cart table only (was affecting every table on the page) */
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
            padding: 15px 12px;
            background-color: #212529;
            color: white;
            white-space: nowrap;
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

        .pay_section .btn
        {
            min-width: 220px;
        }

        /* ---------- Tablets ---------- */
        @media (max-width: 991px)
        {
            .center { width: 95%; }
            .cart_table th, .cart_table td { font-size: 14px; padding: 8px; }
            .th_deg { padding: 12px 8px; }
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

            /* Label shown on the left, taken from data-label in the HTML */
            .cart_table td::before
            {
                content: attr(data-label);
                font-weight: bold;
                text-align: left;
                margin-right: 12px;
            }

            .img_deg { width: 90px; height: 90px; }

            .total_deg { font-size: 18px; padding: 15px 0; }

            .pay_section .btn
            {
                display: block;
                width: 100%;
                max-width: 320px;
                margin: 0 auto;
            }

            .pay_section form { margin: 0; }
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
                     <h3>Cart Box</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->

      <!-- why section -->
      @include('home.why')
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
                    <th class="th_deg">Iteams Title</th>
                    <th class="th_deg">Iteams Quantity</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php $totalprice=0; ?>

            @foreach($cart as $item)

    @php
        $title  = $item->product_title ?? $item->food_title ?? $item->cloth_title;
        $folder = $item->food_id ? 'product/' : ($item->cloth_id ? 'product/' : 'product/');
        $totalprice += $item->price;
    @endphp

    <tr>
        <td data-label="Product">{{ $title }}</td>
        <td data-label="Quantity">{{ $item->quantity }}</td>
        <td data-label="Price">#{{ number_format($item->price) }}</td>
        <td data-label="Image">
            <img class="img_deg" src="{{ asset($folder . $item->image) }}" alt="{{ $title }}">
        </td>
        <td data-label="Action">
            <a class="btn btn-danger"
               onclick="return confirm('Are you sure you want to remove this item?')"
               href="{{ route('remove_cart', $item->id) }}">Remove Item</a>
        </td>
    </tr>

@endforeach

            </tbody>

        </table>

        <div>
            <h1 class="total_deg">Total Price : #{{$totalprice}}</h1>
        </div>

        <div class="pay_section">
            <h1 style="font-size: 25px; padding-bottom: 15px;">Proceed to Order</h1>

            <a href="{{route('transfer')}}" class="btn btn-danger">Pay By Bank Transfer</a>
                <br>
                <br>

            <form action="{{ route('paystack.pay') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-danger">
                    Pay with Card
            </button>

            </form>


        </div>



      </div>
      <!-- arrival section -->
    @include('home.subscribe')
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
