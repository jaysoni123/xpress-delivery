<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        h1, h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        h3 {
            background: #f2f2f2;
            padding: 6px 10px;
            border-left: 4px solid #007bff;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #f9f9f9;
        }
        .section {
            margin: 25px;
        }
        .page-break {
            page-break-after: always;
        }
        footer {
            position: fixed;
            bottom: 15px;
            text-align: center;
            font-size: 10px;
            color: #888;
            width: 100%;
        }
        header {
            text-align: center;
            padding: 10px 0;
            border-bottom: 1px solid #ccc;
        }
        header img {
            height: 40px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
<header>
    <img src="{{ public_path('images/logo.png') }}" alt="Xpress Delivery Logo">
    <h1>Xpress Delivery</h1>
    <p>{{ $title }}</p>
</header>

{{-- ✅ SENDER DETAILS --}}
<div class="section">
    @foreach ($sendersGrouped as $postal => $group)
        <h3>Postal Code: {{ $postal }}</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order No</th>
                    <th>Sender Name</th>
                    <th>Phone</th>
                    <th>Sending From</th>
                    <th>Pickup Day</th>
                    <th>Service Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group as $index => $order)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                        <td>{{ $order->customer->phone ?? 'N/A' }}</td>
                        <td>{{ $order->sending_from }}</td>
                        <td>{{ $order->pickup_day }}</td>
                        <td>{{ $order->service_type }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</div>

<div class="page-break"></div>

{{-- ✅ RECEIVER DETAILS --}}
<div class="section">
    @foreach ($receiversGrouped as $postal => $group)
        <h3>Postal Code: {{ $postal }}</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order No</th>
                    <th>Receiver Name</th>
                    <th>Phone</th>
                    <th>Destination</th>
                    <th>Sending To</th>
                    <th>Delivery Day</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group as $index => $order)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->receiver_fullname ?? 'N/A' }}</td>
                        <td>{{ $order->receiver_phone_number ?? 'N/A' }}</td>
                        <td>{{ $order->destination }}</td>
                        <td>{{ $order->sending_to }}</td>
                        <td>{{ $order->delivery_day }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</div>

<footer>
    Page <span class="pagenum"></span> | Generated on {{ $date }}
</footer>

<script type="text/php">
if (isset($pdf)) {
    $pdf->page_script('
        if ($PAGE_COUNT > 0) {
            $font = $fontMetrics->get_font("DejaVu Sans", "normal");
            $size = 9;
            $pageText = "Page " . $PAGE_NUM . " of " . $PAGE_COUNT;
            $y = 800;
            $x = 520;
            $pdf->text($x, $y, $pageText, $font, $size);
        }
    ');
}
</script>
</body>
</html>