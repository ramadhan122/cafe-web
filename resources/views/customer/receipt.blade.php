<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>
</head>
<body>

<h1>CAFE XYZ</h1>

<hr>

<h2>
    No Antrean:
    {{ $order->queue_number }}
</h2>

<p>
    Nama:
    {{ $order->customer_name }}
</p>

<hr>

@foreach($order->items as $item)

<p>
    {{ $item->qty }}x
    {{ $item->menu->name }}
</p>

@endforeach

<hr>

<h3>
    Total:
    Rp {{ number_format($order->total_price,0,',','.') }}
</h3>

</body>
</html>