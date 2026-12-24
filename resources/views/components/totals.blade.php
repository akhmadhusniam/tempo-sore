@props(['subtotal', 'shipping', 'total'])
<dl class="grid grid-cols-[1fr_auto] gap-y-2 border-t border-line pt-4 tabular-nums">
    <dt class="text-soft">Subtotal</dt><dd class="text-right">@rupiah($subtotal)</dd>
    <dt class="text-soft">Ongkos kirim</dt><dd class="text-right">@rupiah($shipping)</dd>
    <dt class="mt-2 text-lg font-semibold">Total</dt><dd class="mt-2 text-right font-board text-3xl leading-none font-semibold">@rupiah($total)</dd>
</dl>
