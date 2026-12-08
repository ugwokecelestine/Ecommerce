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

        .h2_font
        {
            font-size: 40px;
            padding-bottom: 40px;
        }

        /* Add form: input and button on one line, wrapping on small screens */
        .catagory_form
        {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .input_color
        {
            color: black;
            padding: 8px 12px;
            max-width: 100%;
        }

        /* Two columns, so no card layout needed: just let it use the width available */
        .center
        {
            margin: 30px auto 0;
            width: 100%;
            max-width: 700px;
            text-align: center;
            border: 3px solid white;
        }

        .center td
        {
            padding: 10px;
            vertical-align: middle;
            overflow-wrap: anywhere;   /* long catagory names wrap instead of stretching the table */
        }

        /* Phones */
        @media (max-width: 575px)
        {
            .h2_font
            {
                font-size: 26px;
                padding-bottom: 20px;
            }

            .div_center
            {
                padding-top: 20px;
            }

            .catagory_form .input_color,
            .catagory_form .btn
            {
                width: 100%;
                font-size: 16px;   /* stops iPhones zooming in on tap */
                min-height: 44px;
            }

            .center td .btn
            {
                min-height: 40px;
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

                <h2 class="h2_font">Add Catagory</h2>

                <form class="catagory_form" action="{{route('add_catagory')}}" method="POST">
                    @csrf

                    <input class="input_color" type="text" name="catagory" placeholder="Write catagory name" required>
                    <input type="submit" class="btn btn-primary" name="submit" value="Add Catagory">
                </form>

            </div>

                <table class="center">

                    <thead>
                    <tr>
                        <td>Catagory Name</td>
                        <td>Action</td>
                    </tr>
                    </thead>

                    <tbody>

                    @foreach($data as $item)

                    <tr>
                        <td>{{$item->catagory_name}}</td>
                        <td>
                            <a onclick="return confirm('Are you sure to delete this')" class="btn btn-danger" href="{{route('delete_catagory',$item->id)}}">Delete</a>
                        </td>

                    </tr>

                    @endforeach

                    </tbody>

                </table>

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