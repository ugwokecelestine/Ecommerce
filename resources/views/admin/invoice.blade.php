<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sales Report Document</title>

        <style type="text/css">
            /* PDF-safe CSS only: no flexbox, no media queries (PDF libraries ignore them) */
            @page
            {
                margin: 30px 35px;
            }

            body
            {
                font-family: DejaVu Sans, sans-serif;   /* ships with DomPDF and supports more characters than Helvetica */
                font-size: 14px;
                color: #222;
            }

            h1
            {
                text-align: center;
                font-size: 24px;
                margin: 0 0 20px;
            }

            .report_table
            {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;          /* keeps columns inside the page width */
            }

            .report_table th,
            .report_table td
            {
                border: 1px solid #999;
                padding: 8px 10px;
                text-align: left;
                vertical-align: top;
                word-wrap: break-word;        /* long names and addresses wrap instead of running off the page */
            }

            .report_table th
            {
                width: 38%;
                background: #f0f0f0;
            }

            .product_image
            {
                text-align: center;
                margin-top: 25px;
            }

            .product_image img
            {
                width: 150px;                 /* width only, so the picture keeps its proportions */
            }
        </style>
    </head>

        <body>

            <h1>Sale Report Document</h1>

            <table class="report_table">
                <tr><th>Customer ID</th><td>{{$order->user_id}}</td></tr>
                <tr><th>Customer Name</th><td>{{$order->name}}</td></tr>
                <tr><th>Customer Email</th><td>{{$order->email}}</td></tr>
                <tr><th>Customer Address</th><td>{{$order->address}}</td></tr>
                <tr><th>Customer Phone</th><td>{{$order->phone}}</td></tr>
                <tr><th>Customer Product Title</th><td>{{$order->product_title}}</td></tr>
                <tr><th>Customer Quantity</th><td>{{$order->quantity}}</td></tr>
                <tr><th>Customer Price</th><td>{{$order->price}}</td></tr>
                <tr><th>Customer Payment Status</th><td>{{$order->payment_status}}</td></tr>
                <tr><th>Customer Delivery Status</th><td>{{$order->delivery_status}}</td></tr>
            </table>

            {{-- PDF libraries read images from disk, so use the file path, not a /product/... URL --}}
            @if($order->image && file_exists(public_path('product/'.$order->image)))
            <div class="product_image">
                <img src="{{ public_path('product/'.$order->image) }}" alt="{{$order->product_title}}">
            </div>
            @endif

        </body>

</html>