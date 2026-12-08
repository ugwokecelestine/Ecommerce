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


      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

 

      
      <style type="text/css">

        .center
        {
            margin: auto;
            width:  70%;
            text-align: center;
            padding: 30px;
        }

        .img_deg
        {
            height: 250px;
            width: 250px;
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
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Foods Details</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
    
      <!-- why section -->

      @include('home.why')

      <!-- end why section -->
      
      <!-- arrival section -->



      <div class="col-sm-6 col-md-4 col-lg-4" style="margin: auto; width: 50%; padding: 30px">
         
       @if(session()->has('message'))

       <div class="alert alert-success">

           <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

           {{session()->get('message')}}

       </div>

       @endif


           <div class="img-box">
              <img src="/product/{{$food->image}}" style="padding: 20px" class="img_deg" class="center" alt="">
           </div>
           <div class="detail-box">
              <h5>
                 {{$food->title}}
              </h5>
              @if($food->discount_price!=null)

              <h6 style="color: red">
               Discount Price
               <br>
               #{{$food->discount_price}}
            </h6>

            <h6 style="text-decoration: line-through; color: blue">
               Price
               <br>
               #{{$food->price}}
            </h6>

            @else


            <h6 style="color: blue">
               Price
               <br>
               #{{$food->price}}
            </h6>

            @endif

            <h6>Food Catagory : {{$food->catagory}}</h6>

            <h6>Food Details : {{$food->description}}</h6>

            <h6>Available Food Quantity : {{$food->quantity}}</h6>


            <form action="{{ route('add_food_cart',$food->id) }}" method="Post">

                @csrf

                <div class="row">

                    <div class="col-md-4">

                        <input type="number" name="quantity" value="1" min="1" style="width: 100px">

                    </div>

                    <div class="col-md-4">

                        <input type="submit" value="Add To Cart">

                    </div>




                </div>

              </form>

           </div>
        </div>
     </div>
      <!-- end arrival section -->
      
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