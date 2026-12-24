@props(['order'])
<ul class="divide-y divide-line border-y border-line">
    @foreach ($order->items as $item)
        <li class="flex justify-between gap-4 py-4">
            <div>
                <p class="font-semibold">{{ $item->product_name }}</p>
                <p class="text-muted">{{ $item->color }}, {{ $item->size }} ({{ $item->sku }})</p>
                <p>{{ $item->quantity }} x @rupiah($item->unit_price)</p>
            </div>
            <p class="tabular-nums">@rupiah($item->unit_price * $item->quantity)</p>
        </li>
    @endforeach
</ul>
<x-totals :subtotal="$order->subtotal" :shipping="$order->shipping_cost" :total="$order->total" />
