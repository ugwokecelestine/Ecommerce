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
        .about_form
        {
            max-width: 700px;
            margin: 0 auto;
            text-align: left;
        }

        /* Label and field side by side on desktop (label rule is scoped to this form only) */
        .about_form .div_design
        {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 15px;
        }

        .about_form label
        {
            flex: 0 0 200px;
            margin: 0;
            padding-top: 8px;
        }

        .text_color
        {
            flex: 1;
            min-width: 0;
            color: black;
            padding: 8px 12px;
        }

        .about_form textarea.text_color
        {
            min-height: 150px;
            resize: vertical;
        }

        .about_form .submit_row
        {
            justify-content: center;
        }

        /* Tablets */
        @media (max-width: 767px)
        {
            .about_form label
            {
                flex-basis: 150px;
            }
        }

        /* Phones: label above the field */
        @media (max-width: 575px)
        {
            .font_size
            {
                font-size: 24px;
                padding-bottom: 20px;
            }

            .div_center
            {
                padding-top: 20px;
            }

            .about_form .div_design
            {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
            }

            .about_form label
            {
                flex-basis: auto;
                padding-top: 0;
            }

            .text_color
            {
                width: 100%;
                font-size: 16px;   /* stops iPhones zooming in on tap */
            }

            .about_form .submit_row .btn
            {
                width: 100%;
                min-height: 44px;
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

                    <h1 class="font_size">Add About Us Page Here</h1>

                    <form class="about_form admin_form" action="{{route('add_about')}}" method="POST" enctype="multipart/form-data">

                        @csrf

                        <div class="div_design">
                            <label for="about_title">About Title :</label>
                            <input class="text_color" id="about_title" type="text" name="about_title" placeholder="Write a Title" required>
                        </div>

                        <div class="div_design">
                            <label for="description" style="font-weight: bold;">Description :</label>
                            <textarea name="description" id="description" class="text_color" placeholder="Write a Description" required></textarea>
                        </div>

                        <div class="div_design">
                            <label for="image">About Image Here :</label>
                            <input type="file" id="image" name="image" accept="image/*" required style="flex: 1; min-width: 0;">
                        </div>

                        <div class="div_design submit_row">
                            <input type="submit" value="Add About Us" class="btn btn-primary">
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