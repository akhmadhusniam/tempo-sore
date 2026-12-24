@props(['order'])
@php($closed = in_array($order->status, ['cancelled', 'expired']))
@php($steps = $closed
    ? [['Dipesan', $order->created_at], [\App\Models\Order::STATUSES[$order->status], $order->updated_at]]
    : [['Dipesan', $order->created_at], ['Dibayar', $order->paid_at], ['Dikirim', $order->shipped_at], ['Diterima', $order->completed_at]])
<ol @class(['grid gap-y-0 sm:gap-x-2', 'sm:grid-cols-2' => $closed, 'sm:grid-cols-4' => ! $closed])>
    @foreach ($steps as [$label, $time])
        <li @class(['relative flex gap-4 border-l-3 pb-5 pl-5 last:pb-0 sm:block sm:border-t-3 sm:border-l-0 sm:pt-5 sm:pb-0 sm:pl-0', 'border-court' => $time, 'border-line' => ! $time])>
            <span @class(['absolute top-0 -left-[9.5px] size-4 rounded-full border-3 sm:-top-[9.5px] sm:left-0', 'border-court bg-ball' => $time, 'border-line bg-white' => ! $time])></span>
            <span @class(['clock block w-16 text-3xl', 'text-muted' => ! $time])>{{ $time?->format('H.i') ?? '--.--' }}</span>
            <span><span class="block font-medium">{{ $label }}</span><span class="block text-sm text-muted">{{ $time?->translatedFormat('j F Y') ?? 'Menunggu' }}</span></span>
        </li>
    @endforeach
</ol>
