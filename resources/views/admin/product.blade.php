<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

    @include('admin.css')

    <style type="text/css">

        .div_center
        {
            text-align: center;
            padding-top: 40px;
        }

        .font_size
        {
            font-size: 40px;
            padding-bottom: 40px;
        }

        /* Form card: centred, never wider than the screen */
        .product_form
        {
            max-width: 700px;
            margin: 0 auto;
            text-align: left;
        }

        /* Label and field side by side on desktop (label rule is scoped to this form only) */
        .product_form .div_design
        {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
        }

        .product_form label
        {
            flex: 0 0 200px;
            margin: 0;
        }

        .text_color
        {
            flex: 1;
            min-width: 0;
            color: black;
            padding: 8px 12px;
        }

        .product_form textarea.text_color
        {
            min-height: 90px;
            resize: vertical;
        }

        .product_form .submit_row
        {
            justify-content: center;
        }

        /* Tablets */
        @media (max-width: 767px)
        {
            .product_form label
            {
                flex-basis: 150px;
            }
        }

        /* Phones: label above the field */
        @media (max-width: 575px)
        {
            .font_size
            {
                font-size: 26px;
                padding-bottom: 20px;
            }

            .div_center
            {
                padding-top: 20px;
            }

            .product_form .div_design
            {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
            }

            .product_form label
            {
                flex-basis: auto;
            }

            .text_color
            {
                width: 100%;
                font-size: 16px;   /* stops iPhones zooming in on tap */
            }
        }

    </style>

  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      @include('admin.sidebar')
      <!-- partial -->
      @include('admin.header')
        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">


                @if(session()->has('message'))

                <div class="alert alert-success">

                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>

                    {{session()->get('message')}}

                </div>

                @endif

                <div class="div_center">

                    <h1 class="font_size">Add Product</h1>

                    <form class="product_form admin_form" action="{{route('add_product')}}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="div_design">
                            <label for="title">Product Title :</label>
                            <input class="text_color" id="title" type="text" name="title" placeholder="Write a Title" required>
                        </div>

                        <div class="div_design">
                            <label for="description">Product Description :</label>
                            <textarea class="text_color" id="description" name="description" placeholder="Write a Description" required></textarea>
                        </div>

                        <div class="div_design">
                            <label for="price">Product Price :</label>
                            <input class="text_color" id="price" type="number" name="price" placeholder="Write a Price" required>
                        </div>

                        <div class="div_design">
                            <label for="discount_price">Discount Price :</label>
                            <input class="text_color" id="discount_price" type="number" name="discount_price" placeholder="Write a Discount price">
                        </div>

                        <div class="div_design">
                            <label for="quantity">Product Quantity :</label>
                            <input class="text_color" id="quantity" type="number" min="0" name="quantity" placeholder="Write a Quantity" required>
                        </div>

                        <div class="div_design">
                            <label for="catagory">Product Catagory :</label>
                            <select class="text_color" id="catagory" name="catagory" required>
                                <option value="" selected>Add a catagory here</option>

                                @foreach($catagory as $cat)

                                <option value="{{$cat->catagory_name}}">{{$cat->catagory_name}}</option>

                                @endforeach

                            </select>
                        </div>

                        <div class="div_design">
                            <label for="image">Product Image Here :</label>
                            <input type="file" id="image" name="image" accept="image/*" required style="flex: 1; min-width: 0;">
                        </div>


                        <div class="div_design submit_row">
                            <input type="submit" value="Add Product" class="btn btn-primary">
                        </div>

                    </form>


                </div>


            </div>
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends (opened in admin.header) -->
    </div>
    <!-- container-scroller ends -->
    <!-- plugins:js -->
    @include('admin.script')
    <!-- End custom js for this page -->
  </body>
</html>