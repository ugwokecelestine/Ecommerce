<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

    @include('admin.css')

    <style type="text/css">

        .title_deg
        {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            padding-bottom: 25px;
        }

        /* Search bar: centred, wraps on small screens */
        .user_search
        {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 30px;
        }

        .user_search input[type="text"]
        {
            color: black;
            padding: 8px 12px;
            max-width: 100%;
        }

        /* On desktop it fits the page; on small tablets it scrolls sideways; on phones it becomes cards */
        .table_deg
        {
            border: 2px solid white;
            width: 100%;
            min-width: 800px;
            margin: auto;
            text-align: center;
            border-spacing: 0 10px;
            border-collapse: separate;
        }

        .th_color
        {
            background: rgb(235, 135, 135);
        }

        .th_deg
        {
            padding: 15px 12px;
            background-color: #212529;
            color: white;
            white-space: nowrap;
        }

        .table_deg td
        {
            padding: 8px;
            overflow-wrap: anywhere;   /* long emails and addresses wrap instead of stretching the table */
        }

        /* Phones: the table becomes cards (card rules live in admin-responsive.css) */
        @media (max-width: 575px)
        {
            .table_deg
            {
                min-width: 0;
                border: none;
                border-spacing: 0;
            }

            .title_deg
            {
                font-size: 22px;
            }

            .user_search input[type="text"],
            .user_search input[type="submit"]
            {
                width: 100%;
                font-size: 16px;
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

                <h1 class="title_deg">Registered User Box</h1>

                <!-- Search (GET form, so no @csrf: it only added a token to the URL) -->
                <form class="user_search" action="{{ route('search_users') }}" method="get">

                    <input type="text" name="search" placeholder="Search For Something">

                    <input type="submit" value="search" class="btn btn-outline-primary">

                </form>

                <div class="admin_table_scroll">

                <table class="table_deg admin_table">

                    <thead>
                    <tr class="th_color">

                        <th class="th_deg">Name</th>

                        <th class="th_deg">Email</th>

                        <th class="th_deg">Phone Number</th>

                        <th class="th_deg">Address</th>

                        <th class="th_deg">Send Email</th>

                        <th class="th_deg">Delete</th>

                    </tr>
                    </thead>

                    <tbody>

                    @forelse($users as $user)

                    <tr>

                        <td data-label="Name">{{$user->name}}</td>

                        <td data-label="Email">{{$user->email}}</td>

                        <td data-label="Phone">{{$user->phone}}</td>

                        <td data-label="Address">{{$user->address}}</td>

                        <td data-label="Send Email">
                            <a class="btn btn-info" href="{{ route('reply_useremail',$user->id) }}">Send Email</a>
                        </td>

                        <td data-label="Delete">
                            <a onclick="return confirm('Are you sure to delete this registered user from your database? If yes click OK')" class="btn btn-danger" href="{{route('delete_user',$user->id)}}">Delete</a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6">
                            No Data Found
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

                </div>



            {{-- Pagination link --}}
            <div class="mt-4">
                {{ $users->withQueryString()->links() }}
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