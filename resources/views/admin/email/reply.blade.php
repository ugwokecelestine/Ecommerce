<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

    @include('admin.css')


    <style type="text/css">

        .mail_title
        {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            overflow-wrap: anywhere;   /* a long email address wraps instead of stretching the page */
            padding-top: 20px;
            padding-bottom: 20px;
        }

        /* Form card: centred, never wider than the screen */
        .mail_form
        {
            max-width: 700px;
            margin: 0 auto;
        }

        /* Label and field side by side on desktop (label rule is scoped to this form only) */
        .mail_form .div_deg
        {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding-top: 20px;
        }

        .mail_form label
        {
            flex: 0 0 220px;
            margin: 0;
            padding-top: 8px;
            font-size: 15px;
            font-weight: bold;
            text-align: left;
        }

        .mail_form .mail_input
        {
            flex: 1;
            min-width: 0;
            color: black;
            padding: 8px 12px;
        }

        .mail_form textarea.mail_input
        {
            min-height: 130px;
            resize: vertical;
        }

        .mail_form .submit_row
        {
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Tablets */
        @media (max-width: 767px)
        {
            .mail_form label
            {
                flex-basis: 160px;
            }
        }

        /* Phones: label above the field */
        @media (max-width: 575px)
        {
            .mail_title
            {
                font-size: 22px;
            }

            .mail_form .div_deg
            {
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                padding-top: 14px;
            }

            .mail_form label
            {
                flex-basis: auto;
                padding-top: 0;
            }

            .mail_form .mail_input
            {
                width: 100%;
                font-size: 16px;   /* stops iPhones zooming in on tap */
            }

            .mail_form .submit_row .btn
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

                <h1 class="mail_title">Send Email to {{$contact->email}}</h1>

                <form class="mail_form admin_form" action="{{route('senduser_email',$contact->id)}}" method="Post" >

                    @csrf

                    <div class="div_deg">
                        <label for="greeting">Email Greeting</label>
                        <input class="mail_input" id="greeting" type="text" name="greeting">
                    </div>

                    <div class="div_deg">
                        <label for="firstline">Email Firstline Greetings Of the Day</label>
                        <input class="mail_input" id="firstline" type="text" name="firstline">
                    </div>


                    <div class="div_deg">
                        <label for="body">Email Body (Message)</label>
                        <textarea class="mail_input" id="body" name="body"></textarea>
                    </div>


                    <div class="div_deg">
                        <label for="button">Email Button (Click Here)</label>
                        <input class="mail_input" id="button" type="text" name="button">
                    </div>


                    <div class="div_deg">
                        <label for="url">Email url-link</label>
                        <input class="mail_input" id="url" type="text" inputmode="url" name="url">
                    </div>


                    <div class="div_deg">
                        <label for="lastline">Email Last Line</label>
                        <input class="mail_input" id="lastline" type="text" name="lastline">
                    </div>


                    <div class="div_deg submit_row">
                        <input class="btn btn-primary" type="submit" value="Send Mail">
                        <a class="btn btn-secondary" href="{{route('contacts_mail')}}">Back</a>
                    </div>

                </form>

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