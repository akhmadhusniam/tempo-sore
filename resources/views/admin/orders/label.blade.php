<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label {{ $order->order_number }}</title>
    <style>
        @page { size: A6; margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #e4eaf1; font: 11pt/1.35 Arial, sans-serif; color: #000; }
        main { width: 105mm; min-height: 148mm; margin: 24px auto; padding: 7mm; background: #fff; }
        header, .row { display: flex; justify-content: space-between; gap: 4mm; }
        header { border-bottom: 2px solid #000; padding-bottom: 3mm; font-weight: bold; }
        h1 { margin: 5mm 0 1mm; font-size: 17pt; line-height: 1.15; }
        p { margin: 0 0 1mm; }
        .address { font-size: 13pt; }
        ul { margin: 5mm 0 0; padding: 3mm 0 0; border-top: 1px dashed #000; list-style: none; font-size: 9.5pt; }
        button { display: block; margin: 0 auto 24px; padding: 12px 20px; font: inherit; }
        @media print { body { background: #fff; } main { margin: 0; } button { display: none; } }
    </style>
</head>
<body>
    <main>
        <header><span>{{ config('app.name') }}</span><span>{{ $order->order_number }}</span></header>
        <h1>{{ $order->recipient_name }}</h1>
        <p>{{ $order->phone }}</p>
        <p class="address">{{ $order->shipping_address }}</p>
        @if ($order->tracking_number)
            <p style="margin-top: 4mm"><strong>{{ $order->courier }}</strong> {{ $order->tracking_number }}</p>
        @endif
        <ul>
            @foreach ($order->items as $item)
                <li class="row"><span>{{ $item->product_name }}, {{ $item->color }}, {{ $item->size }}<br>{{ $item->sku }}</span><strong>{{ $item->quantity }}x</strong></li>
            @endforeach
        </ul>
    </main>
    <button onclick="print()">Cetak label</button>
</body>
</html>
