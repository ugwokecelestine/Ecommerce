      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
      integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
      crossorigin="anonymous" referrerpolicy="no-referrer">

<style>
    /* ---------- Search bar ---------- */
    .product_section .search_wrap {
        padding-top: 30px;
        width: 100%;
    }

    .product_section .search_form {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
    }

    .product_section .search_form input[type="text"] {
        flex: 1;
        min-width: 0;          /* lets the input shrink inside flex on small screens */
        padding: 8px 12px;
    }

    /* ---------- Product image ---------- */
    .product_section .box .product_img_box {
        padding: 20px;
    }

    .product_section .box .product_img_box img {
        width: 100%;
        height: auto;
        object-fit: contain;
    }

    /* ---------- Touch-friendly actions (hidden on desktop) ---------- */
    .product_section .box .mobile_actions {
        display: none;
    }

    .product_section .box .mobile_cart_form {
        display: flex;
        gap: 8px;
        justify-content: center;
        align-items: center;
        margin-top: 8px;
    }

    .product_section .box .mobile_cart_form input[type="number"] {
        width: 70px;
        padding: 6px;
        text-align: center;
    }

    /* ---------- Pagination ---------- */
    .product_section .pagination_wrap {
        display: flex;
        justify-content: center;
        padding-top: 20px;
        overflow-x: auto;
    }

    .product_section .pagination_wrap .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }

    /* ---------- Tablets and phones, and any touch screen ----------
       The hover overlay (Product Details / Add To Cart) cannot be used
       on touch screens, so hide it and show always-visible buttons. */
    @media (hover: none), (max-width: 991px) {
        .product_section .box .option_container {
            display: none !important;
        }

        .product_section .box .mobile_actions {
            display: block;
            padding: 0 10px 15px;
            text-align: center;
        }

        .product_section .box .mobile_actions .btn {
            min-height: 40px;
        }
    }

    /* ---------- Phones: two cards per row ---------- */
    @media (max-width: 575px) {
        .product_section .row > [class*="col-"] {
            padding-left: 6px;
            padding-right: 6px;
        }

        .product_section .box .product_img_box {
            padding: 8px;
        }

        .product_section .box .product_img_box img {
            height: 150px !important;
        }

        .product_section .box .detail-box h5 {
            font-size: 14px;
        }

        .product_section .box .detail-box h6 {
            font-size: 12px;
        }

        .product_section .box .mobile_actions {
            padding: 0 6px 12px;
        }

        .product_section .box .mobile_actions .btn {
            font-size: 12px;
            padding: 6px 4px;
        }

        .product_section .box .mobile_cart_form {
            flex-direction: column;
        }

        .product_section .box .mobile_cart_form input[type="number"],
        .product_section .box .mobile_cart_form .btn {
            width: 100%;
        }
    }
</style>

<section class="product_section layout_padding">
    <div class="container">
       <div class="heading_container heading_center">

          <div class="search_wrap">

            <!-- Search (GET form: no @csrf needed, it only added a token to the URL) -->
            <form class="search_form" action="{{route('search_product')}}" method="GET">

                <input type="text" name="search" placeholder="search for something">

                <button class="my-2 btn my-sm-0 nav_search-btn" type="submit" aria-label="Search">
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
          <!-- 2 per row on phones, 3 on tablets and desktop -->
          <div class="col-6 col-md-4 col-lg-4">
             <div class="box">

                <!-- Desktop only: hover overlay -->
                <div class="option_container">
                   <div class="options">
                      <a href="{{route('product_details',$products->id)}}" class="option1">
                      Product Details
                      </a>

                      <form action="{{ route('add_cart',$products->id) }}" method="Post">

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

                <div class="img-box product_img_box">
                   <img src="/product/{{$products->image}}" alt="{{$products->title}}">
                </div>
                <div class="detail-box">
                   <h5>
                      {{$products->title}}
                   </h5>
                   @if($products->discount_price!=null)

                   <h6 style="color: red">
                    Discount Price
                    <br>
                    #{{$products->discount_price}}
                 </h6>

                 <h6 style="text-decoration: line-through; color: blue">
                    Price
                    <br>
                    #{{$products->price}}
                 </h6>

                 @else


                 <h6 style="color: blue">
                    Price
                    <br>
                    #{{$products->price}}
                 </h6>

                 @endif

                </div>

                <!-- Phones, tablets and touch screens: always-visible buttons -->
                <div class="mobile_actions">
                    <a href="{{route('product_details',$products->id)}}" class="btn btn-outline-dark btn-block">
                        Product Details
                    </a>

                    <form class="mobile_cart_form" action="{{ route('add_cart',$products->id) }}" method="POST">

                        @csrf

                        <input type="number" name="quantity" value="1" min="1" aria-label="Quantity">

                        <button type="submit" class="btn btn-danger">Add To Cart</button>

                    </form>
                </div>

             </div>
          </div>

          @endforeach

       </div>

       <div class="pagination_wrap">

          {!! $product->withQueryString()->links('pagination::bootstrap-5') !!}

       </div>

    </div>
 </section>
