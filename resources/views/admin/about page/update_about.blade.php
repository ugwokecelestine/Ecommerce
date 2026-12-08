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

        .about_form .current_img
        {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .about_form .submit_row
        {
            justify-content: center;
            flex-wrap: wrap;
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

            .about_form .current_img
            {
                align-self: flex-start;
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

                <h1 class="font_size">Update About Page</h1>

                <form class="about_form admin_form" action="{{route('update_about_confirm',$about->id)}}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="div_design">
                        <label for="about_title">About Title :</label>
                        <input class="text_color" id="about_title" type="text" name="about_title" placeholder="Write a Title" required value="{{$about->about_title}}">
                    </div>

                    <div class="div_design">
                        <label for="description" style="font-weight: bold;">Description :</label>
                        <!-- A textarea has no value attribute: its text goes between the tags -->
                        <textarea name="description" id="description" class="text_color" placeholder="Write a Description" required>{{$about->description}}</textarea>
                    </div>

                    <div class="div_design">
                        <label>Current about Image:</label>
                        <img class="current_img" src="/about/{{$about->image}}" alt="{{$about->about_title}}">
                    </div>

                    <div class="div_design">
                        <label for="image">Change About Image Here:</label>
                        <input type="file" id="image" name="image" accept="image/*" style="flex: 1; min-width: 0;">
                    </div>


                    <div class="div_design submit_row">
                        <input type="submit" value="Update About" class="btn btn-primary">
                        <a class="btn btn-secondary" href="{{route('show_about')}}">Back</a>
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
</html><!DOCTYPE html>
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

        .about_form .current_img
        {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .about_form .submit_row
        {
            justify-content: center;
            flex-wrap: wrap;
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

            .about_form .current_img
            {
                align-self: flex-start;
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

                <h1 class="font_size">Update About Page</h1>

                <form class="about_form admin_form" action="{{route('update_about_confirm',$about->id)}}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="div_design">
                        <label for="about_title">About Title :</label>
                        <input class="text_color" id="about_title" type="text" name="about_title" placeholder="Write a Title" required value="{{$about->about_title}}">
                    </div>

                    <div class="div_design">
                        <label for="description" style="font-weight: bold;">Description :</label>
                        <!-- A textarea has no value attribute: its text goes between the tags -->
                        <textarea name="description" id="description" class="text_color" placeholder="Write a Description" required>{{$about->description}}</textarea>
                    </div>

                    <div class="div_design">
                        <label>Current about Image:</label>
                        <img class="current_img" src="/about/{{$about->image}}" alt="{{$about->about_title}}">
                    </div>

                    <div class="div_design">
                        <label for="image">Change About Image Here:</label>
                        <input type="file" id="image" name="image" accept="image/*" style="flex: 1; min-width: 0;">
                    </div>


                    <div class="div_design submit_row">
                        <input type="submit" value="Update About" class="btn btn-primary">
                        <a class="btn btn-secondary" href="{{route('show_about')}}">Back</a>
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