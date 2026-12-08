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
        .testimonial_form
        {
            max-width: 700px;
            margin: 0 auto;
            text-align: left;
        }

        /* Label and field side by side on desktop (label rule is scoped to this form only) */
        .testimonial_form .div_design
        {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-bottom: 15px;
        }

        .testimonial_form label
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

        .testimonial_form textarea.text_color
        {
            min-height: 130px;
            resize: vertical;
        }

        .testimonial_form .current_img
        {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .testimonial_form .submit_row
        {
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Tablets */
        @media (max-width: 767px)
        {
            .testimonial_form label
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

            .testimonial_form .div_design
            {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
            }

            .testimonial_form label
            {
                flex-basis: auto;
                padding-top: 0;
            }

            .text_color
            {
                width: 100%;
                font-size: 16px;   /* stops iPhones zooming in on tap */
            }

            .testimonial_form .current_img
            {
                align-self: flex-start;
            }

            .testimonial_form .submit_row .btn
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

                <h1 class="font_size">Update Testimonial</h1>

                <form class="testimonial_form admin_form" action="{{route('update_testimonial_confirm',$testimonial->id)}}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <div class="div_design">
                        <label for="name">Customer Name :</label>
                        <input class="text_color" id="name" type="text" name="name" placeholder="Write customer name here" required value="{{$testimonial->name}}">
                    </div>

                    <div class="div_design">
                        <label for="title">Title :</label>
                        <input class="text_color" id="title" type="text" name="title" placeholder="Write a Title" required value="{{$testimonial->title}}">
                    </div>

                    <div class="div_design">
                        <label for="description" style="font-weight: bold;">Description :</label>
                        <!-- A textarea has no value attribute: its text goes between the tags -->
                        <textarea name="description" id="description" class="text_color" placeholder="Write a Description" required>{{$testimonial->description}}</textarea>
                    </div>

                    <div class="div_design">
                        <label>Current Customer Image:</label>
                        <img class="current_img" src="/testimonial/{{$testimonial->image}}" alt="{{$testimonial->name}}">
                    </div>

                    <div class="div_design">
                        <label for="image">Change Customer Image Here:</label>
                        <input type="file" id="image" name="image" accept="image/*" style="flex: 1; min-width: 0;">
                    </div>


                    <div class="div_design submit_row">
                        <input type="submit" value="Update testimonial" class="btn btn-primary">
                        <a class="btn btn-secondary" href="{{route('show_testimonial')}}">Back</a>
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