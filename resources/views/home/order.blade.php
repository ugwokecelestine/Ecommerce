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
      <link rel="shortcut icon" href="{{asset('images/favicon.png')}}" type="">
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

        /* ---------- Orders container ---------- */
        .center
        {
            margin: auto;
            width: 95%;
            max-width: 1200px;
            padding: 30px 0;
            text-align: center;
        }

        /* Borders scoped to the orders table only */
        .order_table
        {
            width: 100%;
            border-collapse: collapse;
        }

        .order_table th,
        .order_table td
        {
            border: 1px solid black;
            padding: 10px;
            vertical-align: middle;
        }

        .th_deg
        {
            padding: 12px 10px;
            background-color: #212529;
            color: white;
            white-space: nowrap;
            font-size: 18px;
            font-weight: bold;
        }

        .order_img
        {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        /* ---------- Tablets ---------- */
        @media (max-width: 991px)
        {
            .order_table th, .order_table td { font-size: 14px; padding: 8px; }
            .th_deg { font-size: 14px; padding: 10px 6px; white-space: normal; }
            .order_img { width: 70px; height: 70px; }
        }

        /* ---------- Phones: each order becomes a card ---------- */
        @media (max-width: 575px)
        {
            .center { width: 100%; padding: 20px 12px; }

            .order_table,
            .order_table tbody,
            .order_table tr,
            .order_table td
            {
                display: block;
                width: 100%;
            }

            .order_table thead { display: none; }

            .order_table tr
            {
                margin-bottom: 18px;
                border: 1px solid black;
                border-radius: 6px;
                overflow: hidden;
                background: #fff;
            }

            .order_table td
            {
                display: flex;
                justify-content: space-between;
                align-items: center;
                text-align: right;
                border: none;
                border-bottom: 1px solid #ddd;
                padding: 10px 12px;
                font-size: 15px;
            }

            .order_table td:last-child { border-bottom: none; }

            /* Label on the left, taken from data-label in the HTML */
            .order_table td::before
            {
                content: attr(data-label);
                font-weight: bold;
                text-align: left;
                margin-right: 12px;
            }

            .order_table td p { margin: 0; }

            .order_img { width: 90px; height: 90px; }
        }

      </style>

    </head>

   <body>
      <div class="hero_area">
         <!-- header section strats -->
        @include('home.header')
         <!-- end header section -->

       <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Order Box</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
         <!-- slider section -->

         <!-- end slider section -->

      <!-- why section -->

      <!-- end why section -->

      <!-- arrival section -->

      <!-- end arrival section -->

      <!-- product section -->

      <!-- end product section -->



      <div class="center">


        <table class="order_table">

            <thead>
                <tr>
                    <th class="th_deg">Iteams</th>

                    <th class="th_deg">Quantity</th>

                    <th class="th_deg">Price</th>

                    <th class="th_deg">Payment Status</th>

                    <th class="th_deg">Delivery Status</th>

                    <th class="th_deg">Image</th>

                    <th class="th_deg">Cancel Order</th>
                </tr>
            </thead>

            <tbody>
@foreach($order as $item)

    @php
        $title  = $item->product_title ?? $item->food_title ?? $item->cloth_title;
        $folder = $item->food_id ? 'product/' : ($item->cloth_id ? 'product/' : 'product/');
    @endphp

    <tr>
        <td data-label="Product">{{ $title }}</td>
        <td data-label="Quantity">{{ $item->quantity }}</td>
        <td data-label="Price">#{{ number_format($item->price) }}</td>
        <td data-label="Payment">{{ $item->payment_status }}</td>
        <td data-label="Delivery">{{ $item->delivery_status }}</td>
        <td data-label="Image">
            <img class="order_img" src="{{ asset($folder . $item->image) }}" alt="{{ $title }}">
        </td>
        <td data-label="Action">
            @if(in_array($item->delivery_status, ['pending', 'processing']))
                <a onclick="return confirm('Are you sure you want to cancel this order?')"
                   href="{{ route('cancel_order', $item->id) }}"
                   class="btn btn-danger">Cancel Order</a>
            @else
                <p style="color: rgb(19, 0, 128)">Not Allowed</p>
            @endif
        </td>
    </tr>

@endforeach

            </tbody>

        </table>

      </div>

      @include('home.why')
        @include('home.new_arrival')

      <!-- subscribe section -->
      <!-- end subscribe section -->
      <!-- client section -->

      <!-- end client section -->

      <!-- footer start -->
      @include('home.footer')
      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto"> Copyright © vitawithmilia 2026 Build By <a href="https://ugwokecelestine.github.io/portfolio.github.io/">Engr.Ugwoke Onyedikachi.C.</a><br>

         <a href="https://" target="_blank"></a>

         </p>
      </div>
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