@props(['subtotal', 'shipping', 'total'])
<dl class="mt-4 grid grid-cols-[1fr_auto] gap-y-1 tabular-nums">
    <dt>Subtotal</dt><dd class="text-right">@rupiah($subtotal)</dd>
    <dt>Ongkos kirim</dt><dd class="text-right">@rupiah($shipping)</dd>
    <dt class="mt-2 text-lg font-bold">Total</dt><dd class="mt-2 text-right text-lg font-bold">@rupiah($total)</dd>
</dl>
