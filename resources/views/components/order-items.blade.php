@props(['order'])
<ul class="divide-y divide-line">
    @foreach ($order->items as $item)
        <li class="flex justify-between gap-4 py-4 first:pt-0">
            <div>
                <p class="font-medium">{{ $item->product_name }}</p>
                <p class="text-sm text-muted">{{ $item->color }}, {{ $item->size }} ({{ $item->sku }})</p>
                <p class="mt-1 text-sm text-soft tabular-nums">{{ $item->quantity }} x @rupiah($item->unit_price)</p>
            </div>
            <p class="tabular-nums">@rupiah($item->unit_price * $item->quantity)</p>
        </li>
    @endforeach
</ul>
<x-totals :subtotal="$order->subtotal" :shipping="$order->shipping_cost" :total="$order->total" />
