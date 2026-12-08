      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" 
      integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" 
      crossorigin="anonymous" referrerpolicy="no-referrer">
<section class="product_section layout_padding">
    <div class="container">
       <div class="heading_container heading_center">
       
          <br><br>

          <div>


            <form action="{{route('search_food')}}" method="GET">


                @csrf

                <input style="width: 500px" type="text" name="search" placeholder="search for something">

                <button class="my-2 btn my-sm-0 nav_search-btn" type="submit">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    </button>

            </form>

          </div>

       </div>


       @if(session()->has('message'))

       <div class="alert alert-success">

           <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

           {{session()->get('message')}}

       </div>

       @endif

       <div class="row">

        @foreach($product as $products)
          <div class="col-sm-6 col-md-4 col-lg-4">
             <div class="box">
                <div class="option_container">
                   <div class="options">
                      <a href="{{route('food_details',$foods->id)}}" class="option1">
                      Product Details
                      </a>

                      <form action="{{ route('add_food_cart',$foods->id) }}" method="Post">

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
                <div class="img-box" style="padding: 20px">
                   <img src="/product/{{$foods->image}}" alt="">
                </div>
                <div class="detail-box">
                   <h5>
                      {{$foods->title}}
                   </h5>
                   @if($foods->discount_price!=null)

                   <h6 style="color: red">
                    Discount Price
                    <br>
                    #{{$foods->discount_price}}
                 </h6>

                 <h6 style="text-decoration: line-through; color: blue">
                    Price
                    <br>
                    #{{$foods->price}}
                 </h6>

                 @else


                 <h6 style="color: blue">
                    Price
                    <br>
                    #{{$foods->price}}
                 </h6>

                 @endif

                </div>
             </div>
          </div>

          @endforeach

    </div>
      <div>
         <span style="padding-top: 20px;">

          {!! $food->withQueryString()->links('pagination::bootstrap-5') !!}

         </span>
      </div>
 </section>
