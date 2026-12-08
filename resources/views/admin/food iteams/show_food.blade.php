
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

    @include('admin.css')
    <style type="text/css">

    /* Full width on desktop; scrolls sideways on tablets; cards on phones */
    .center
    {
        margin: 40px auto 0;
        width: 100%;
        min-width: 900px;
        border: 2px solid white;
        text-align: center;
    }

    .font_size
    {
        text-align: center;
        font-size: 40px;
        padding-top: 20px;
    }

    .img_size
    {
        width: 100px;
        height: 100px;
        object-fit: cover;
    }

    .th_color
    {
        background: skyblue;
    }

    .th_deg
    {
        padding: 15px 12px;
        background-color: #212529;
        color: white;
        white-space: nowrap;
    }

    .center td
    {
        padding: 8px;
        overflow-wrap: anywhere;   /* long descriptions wrap instead of stretching the table */
    }

    /* Phones: the table becomes cards (card rules live in admin-responsive.css) */
    @media (max-width: 575px)
    {
        .center
        {
            min-width: 0;
            border: none;
            margin-top: 20px;
        }

        .font_size
        {
            font-size: 26px;
        }

        .img_size
        {
            width: 90px;
            height: 90px;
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

                <h2 class="font_size">All Foods</h2>

                <div class="admin_table_scroll">

                <table class="center admin_table">

                    <thead>
                    <tr class="th_color">

                        <th class="th_deg">Food Title</th>

                        <th class="th_deg">Description</th>

                        <th class="th_deg">Quantity</th>

                        <th class="th_deg">Catagory</th>

                        <th class="th_deg">Price</th>

                        <th class="th_deg">Discount Price</th>

                        <th class="th_deg">Food Image</th>

                        <th class="th_deg">Delete</th>

                        <th class="th_deg">Edit</th>


                    </tr>
                    </thead>

                    <tbody>

                    

                    @foreach($foods as $food)

                    <tr>

                        <td data-label="Title">{{$food->title}}</td>

                        <td data-label="Description">{{$food->description}}</td>

                        <td data-label="Quantity">{{$food->quantity}}</td>

                        <td data-label="Catagory">{{$food->catagory}}</td>

                        <td data-label="Price">{{$food->price}}</td>

                        <td data-label="Discount Price">{{$food->discount_price}}</td>

                        <td data-label="Image">

                            <img class="img_size" src="/product/{{$food->image}}" alt="{{$food->title}}">

                        </td>

                        <td data-label="Delete">
                            <a onclick="return confirm('Are you sure to delete this')" class="btn btn-danger" href="{{route('delete_food',$food->id)}}">Delete</a>
                        </td>

                        <td data-label="Edit">
                            <a class="btn btn-success" href="{{route('update_food',$food->id)}}">Edit</a>
                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

                </div>

            {{-- Pagination link --}}
            <div class="mt-4">
                {{ $foods->withQueryString()->links() }}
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
