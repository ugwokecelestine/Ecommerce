<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->

    @include('admin.css')



    <style type="text/css">

        /* Stops the wide table from stretching the whole page wider than the screen */
        .main-panel,
        .content-wrapper
        {
            min-width: 0;
            max-width: 100%;
        }

        .title_deg
        {
            text-align: center;
            font-size: 25px;
            font-weight: bold;
            padding-bottom: 25px;
        }

        /* Search bar: centred, wraps on small screens */
        .order_search
        {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 30px;
        }

        .order_search input[type="text"]
        {
            color: black;
            padding: 8px 12px;
            max-width: 100%;
        }

        /* Desktop and tablet: 16 columns need room, so the table scrolls sideways */
        .admin_table_scroll
        {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table_deg
        {
            border: 2px solid white;
            width: 100%;
            min-width: 1600px;
            margin: auto;
            text-align: center;
            border-collapse: collapse;
        }

        .th_color
        {
            background-color: #212529;
            color: white;
        }

        .th_deg
        {
            padding: 8px 6px;
            white-space: nowrap;
        }

        .table_deg td
        {
            padding: 8px 6px;
        }

        .img_size
        {
            width: 100px;
            height: 80px;
            object-fit: cover;
        }

        /* Phone controls: Smaller / Bigger / cards (shown by the script, on phones only) */
        .view_controls
        {
            display: none;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .view_controls .btn
        {
            min-height: 44px;
        }

        /* ---------- Phone: WHOLE TABLE mode ----------
           The script adds .fit_wrap and scales the table so every column fits the
           screen width. Pinch to zoom in on any part. */
        .fit_wrap
        {
            overflow: hidden !important;
        }

        .fit_wrap .table_deg
        {
            width: 760px;
            min-width: 760px;
        }

        .fit_wrap .th_deg
        {
            white-space: normal;
            padding: 3px;
            font-size: 11px;
        }

        .fit_wrap .table_deg td
        {
            padding: 3px;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .fit_wrap .img_size
        {
            width: 40px;
            height: 32px;
        }

        .fit_wrap .btn
        {
            padding: 2px 4px;
            font-size: 10px;
        }

        .fit_wrap .table_deg td p
        {
            margin: 0;
        }

        /* ---------- Phone: CARD mode (table keeps the admin_table class) ---------- */
        @media (max-width: 575px)
        {
            .title_deg
            {
                font-size: 22px;
            }

            .order_search input[type="text"],
            .order_search input[type="submit"]
            {
                width: 100%;
                font-size: 16px;
            }

            .table_deg.admin_table
            {
                min-width: 0;
                border: none;
            }

            .table_deg.admin_table td p
            {
                margin: 0;
            }

            .table_deg.admin_table .img_size
            {
                width: 80px;
                height: 70px;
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

                <h1 class="title_deg">All Orders</h1>

                <!-- Search (GET form, so no @csrf: it only added a token to the URL) -->
                <form class="order_search" action="{{ route('search') }}" method="get">

                    <input type="text" name="search" placeholder="Search For Something">

                    <input type="submit" value="search" class="btn btn-outline-primary">

                </form>

                <!-- Phones only: make the whole table smaller or bigger, or switch to cards -->
                <div class="view_controls" id="viewControls">
                    <button type="button" id="btnSmaller" class="btn btn-outline-light">Smaller</button>
                    <button type="button" id="btnBigger" class="btn btn-outline-light">Bigger</button>
                    <button type="button" id="viewToggle" class="btn btn-outline-light">Show as cards</button>
                </div>

                <div class="admin_table_scroll" id="orderWrap">

                <table class="table_deg admin_table" id="orderTable">

                    <thead>
                    <tr class="th_color">

                        <th class="th_deg">Name</th>

                        <th class="th_deg">Email</th>

                        <th class="th_deg">Address</th>

                        <th class="th_deg">Phone</th>

                        <th class="th_deg">Iteams</th>

                        <th class="th_deg">Quantity</th>

                        <th class="th_deg">Price</th>

                        <th class="th_deg">Payment Status</th>

                        <th class="th_deg">Delivery Status</th>

                        <th class="th_deg">Iteams Image</th>

                        <th class="th_deg">Paystack Reference</th>

                        <th class="th_deg">Payment Received</th>

                        <th class="th_deg">Delivered</th>

                        <th class="th_deg">PDF Report</th>

                        <th class="th_deg">Send Email</th>

                        <th class="th_deg">Delete</th>

                    </tr>
                    </thead>

                    <tbody>

                    @forelse($orders as $order)


                    <tr>

                        <td data-label="Name">{{$order->name}}</td>
                        <td data-label="Email">{{$order->email}}</td>
                        <td data-label="Address">{{$order->address}}</td>
                        <td data-label="Phone">{{$order->phone}}</td>
                        <td data-label="Product">{{$order->product_title ?? $order->food_title ?? $order->food_title ?? $order->cloth_title}}</td>
                        <td data-label="Quantity">{{$order->quantity}}</td>
                        <td data-label="Price">{{$order->price}}</td>
                        <td data-label="Payment Status">{{$order->payment_status}}</td>
                        <td data-label="Delivery Status">{{$order->delivery_status}}</td>
                        <td data-label="Image">
                            <img class="img_size" src="/product/{{$order->image}}" alt="{{$order->product_title}}">
                        </td>

                        <td data-label="Paystack Ref">{{$order->paystack_reference}}</td>


                        <td data-label="Payment Received">
                            @if($order->payment_status=='pending')

                            <a href="{{ route('payment_received',$order->id) }}" onclick="return confirm('Are You Sure This Product Is Paid!!!')" class="btn btn-primary">Payment Received</a>

                            @else

                            <p style="color: green;">Paid</p>

                            @endif

                        </td>


                        <td data-label="Delivered">
                            @if($order->delivery_status=='pending')

                            <a href="{{ route('delivered',$order->id) }}" onclick="return confirm('Are You Sure This Product Is Delivered!!!')" class="btn btn-primary">Delivered</a>

                            @else

                            <p style="color: green;">Delivered</p>

                            @endif

                        </td>


                        <td data-label="PDF Report">
                            <a class="btn btn-secondary" href="{{ route('print_pdf',$order->id) }}">Print PDF</a>
                        </td>

                        <td data-label="Send Email">
                            <a class="btn btn-info" href="{{ route('send_email',$order->id) }}">Send Email</a>
                        </td>

                        <td data-label="Delete">
                            <a onclick="return confirm('Are you sure to delete this')" class="btn btn-danger" href="{{route('delete_order',$order->id)}}">Delete</a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="16">
                            No Data Found
                        </td>
                    </tr>

                    @endforelse

                    </tbody>

                </table>

                </div>



            {{-- Pagination link --}}
            <div class="mt-4">
                {{ $orders->withQueryString()->links() }}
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

    <script>
        /* On phones, shrink the whole orders table so every column fits the screen width.
           Smaller / Bigger fine-tune the size, and the third button switches to one card per order.
           On tablets and desktops nothing changes: the table scrolls sideways as before. */
        (function () {
            var wrap     = document.getElementById('orderWrap');
            var table    = document.getElementById('orderTable');
            var controls = document.getElementById('viewControls');
            var btnMode  = document.getElementById('viewToggle');
            var btnSmall = document.getElementById('btnSmaller');
            var btnBig   = document.getElementById('btnBigger');

            var small  = window.matchMedia('(max-width: 767px)');   // phones, including landscape
            var cardOk = window.matchMedia('(max-width: 575px)');   // card layout only exists up to here
            var mode   = 'fit';    // 'fit' = whole table, 'cards' = one card per order
            var factor = 1;        // 1 = exactly the screen width, lower = smaller

            function reset() {
                table.style.transform = '';
                table.style.transformOrigin = '';
                wrap.style.height = '';
                wrap.classList.remove('fit_wrap');
            }

            function apply() {
                if (!small.matches) {                        // tablet and desktop: leave the table alone
                    table.classList.add('admin_table');
                    reset();
                    controls.style.display = 'none';
                    return;
                }

                controls.style.display = 'flex';
                btnMode.style.display = cardOk.matches ? '' : 'none';

                if (mode === 'cards' && cardOk.matches) {
                    table.classList.add('admin_table');
                    reset();
                    btnSmall.style.display = 'none';
                    btnBig.style.display = 'none';
                    btnMode.textContent = 'Show whole table';
                    return;
                }

                // Whole table mode
                btnSmall.style.display = '';
                btnBig.style.display = '';
                table.classList.remove('admin_table');       // turns the card layout off
                wrap.classList.add('fit_wrap');
                table.style.transform = 'none';

                // Measure the real screen width, not the container: the container can be
                // stretched wider than the screen by the table itself.
                var screenWidth = document.documentElement.clientWidth - 24;
                var available   = Math.min(wrap.clientWidth || screenWidth, screenWidth);
                var scale       = Math.min(1, available / table.offsetWidth) * factor;

                table.style.transformOrigin = '0 0';
                table.style.transform = 'scale(' + scale + ')';
                wrap.style.height = Math.ceil(table.offsetHeight * scale) + 'px';
                btnMode.textContent = 'Show as cards';
            }

            btnMode.addEventListener('click', function () {
                mode = (mode === 'fit') ? 'cards' : 'fit';
                factor = 1;
                apply();
            });

            btnSmall.addEventListener('click', function () {
                factor = Math.max(0.3, factor - 0.1);
                apply();
            });

            btnBig.addEventListener('click', function () {
                factor = Math.min(1, factor + 0.1);          // never bigger than the screen width
                apply();
            });

            window.addEventListener('resize', apply);
            window.addEventListener('load', apply);          // again after images and fonts finish loading
            apply();
        })();
    </script>
  </body>
</html>