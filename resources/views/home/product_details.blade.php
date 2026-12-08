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

        /* ---------- Product details layout ---------- */
        .product_detail_section
        {
            padding: 40px 0;
        }

        .product_detail_img
        {
            display: block;
            width: 100%;
            max-width: 420px;
            height: auto;
            object-fit: contain;
            margin: 0 auto;
            padding: 20px;
        }

        .product_detail_info h5
        {
            font-size: 24px;
            margin-bottom: 15px;
        }

        .product_detail_info h6
        {
            line-height: 1.6;
            margin-bottom: 12px;
            overflow-wrap: break-word;   /* long descriptions never overflow */
            word-break: break-word;
        }

        .detail_cart_form
        {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .detail_cart_form input[type="number"]
        {
            width: 100px;
            padding: 8px;
        }

        /* ---------- Tablets ---------- */
        @media (max-width: 991px)
        {
            .product_detail_img { max-width: 340px; }
            .product_detail_info h5 { font-size: 22px; }
        }

        /* ---------- Phones: image on top, details below, centered ---------- */
        @media (max-width: 767px)
        {
            .product_detail_section { padding: 25px 0; }

            .product_detail_img { max-width: 280px; padding: 10px; }

            .product_detail_info { text-align: center; margin-top: 20px; }

            .product_detail_info h5 { font-size: 20px; }

            .detail_cart_form
            {
                flex-direction: column;
                align-items: stretch;
                max-width: 320px;
                margin-left: auto;
                margin-right: auto;
            }

            .detail_cart_form input[type="number"],
            .detail_cart_form .btn
            {
                width: 100%;
                min-height: 44px;
            }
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
                     <h3>Products Details</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->

      <!-- why section -->

      @include('home.why')

      <!-- end why section -->

      <!-- product details section -->
      <section class="product_detail_section">
         <div class="container">

            @if(session()->has('message'))

            <div class="alert alert-success">

                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

                {{session()->get('message')}}

            </div>

            @endif

            <div class="row align-items-center">

               <!-- Image: top on phones, left on tablets and desktop -->
               <div class="col-12 col-md-6">
                  <div class="img-box">
                     <img src="/product/{{$product->image}}" class="img-fluid product_detail_img" alt="{{$product->title}}">
                  </div>
               </div>

               <!-- Details -->
               <div class="col-12 col-md-6">
                  <div class="detail-box product_detail_info">
                     <h5>
                        {{$product->title}}
                     </h5>
                     @if($product->discount_price!=null)

                     <h6 style="color: red">
                      Discount Price
                      <br>
                      #{{$product->discount_price}}
                   </h6>

                   <h6 style="text-decoration: line-through; color: blue">
                      Price
                      <br>
                      #{{$product->price}}
                   </h6>

                   @else


                   <h6 style="color: blue">
                      Price
                      <br>
                      #{{$product->price}}
                   </h6>

                   @endif

                   <h6>Product Catagory : {{$product->catagory}}</h6>

                   <h6>Product Details : {{$product->description}}</h6>

                   <h6>Available Product Quantity : {{$product->quantity}}</h6>


                   <form class="detail_cart_form" action="{{ route('add_cart',$product->id) }}" method="POST">

                       @csrf

                       <input type="number" name="quantity" value="1" min="1" aria-label="Quantity">

                       <input type="submit" value="Add To Cart" class="btn btn-danger">

                   </form>

                  </div>
               </div>

            </div>
         </div>
      </section>
      <!-- end product details section -->

      </div>
      <!-- end hero_area (your original page closed it at this point too) -->

      <!-- product section -->

      <!-- end product section -->
      @include('home.new_arrival')

      <!-- subscribe section -->


      <!-- end subscribe section -->
      <!-- client section -->

      @include('home.client')

      @include('home.subscribe')


      <!-- end client section -->
      <!-- footer start -->

      @include('home.footer')

      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto"> Copyright © vitawithmilia 2026 Build By <a href="https://ugwokecelestine.github.io/portfolio.github.io/">Engr.Ugwoke Onyedikachi.C.</a><br>

             <a href="https://" target="_blank"> </a>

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