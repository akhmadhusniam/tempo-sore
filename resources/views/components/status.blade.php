@props(['order'])
<span @class([
    'inline-flex items-center gap-2 rounded-md px-2.5 py-1 text-sm font-medium whitespace-nowrap',
    'bg-ball text-ink' => $order->status === 'pending_payment',
    'bg-[#dde9f7] text-court-deep' => in_array($order->status, ['paid', 'shipped']),
    'bg-[#dff2e8] text-good' => $order->status === 'completed',
    'bg-mist text-soft' => in_array($order->status, ['cancelled', 'expired']),
])>{{ $order->status === 'paid' && ! request()->routeIs('admin.*') ? 'Sedang disiapkan' : \App\Models\Order::STATUSES[$order->status] }}</span>
