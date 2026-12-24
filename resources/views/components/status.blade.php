@props(['order'])
<span @class([
    'inline-block rounded-sm px-2 py-1 text-sm font-semibold whitespace-nowrap',
    'bg-[#fbdccd] text-[#7a2a0b]' => $order->status === 'pending_payment',
    'bg-[#dfe8dc] text-court-dark' => in_array($order->status, ['paid', 'shipped', 'completed']),
    'bg-line text-ink' => in_array($order->status, ['cancelled', 'expired']),
])>{{ $order->status === 'paid' && ! request()->routeIs('admin.*') ? 'Sedang disiapkan' : \App\Models\Order::STATUSES[$order->status] }}</span>
