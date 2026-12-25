@props(['product'])
{{-- Harga yang berlaku; harga normal dicoret selama diskon. --}}
@if ($product->onSale())
    <span {{ $attributes->class('tabular-nums') }}><s class="text-muted"><span class="sr-only">Harga normal </span>@rupiah($product->price)</s> <span class="font-semibold text-ink"><span class="sr-only">Harga diskon </span>@rupiah($product->finalPrice())</span></span>
@else
    <span {{ $attributes->class('tabular-nums') }}>@rupiah($product->price)</span>
@endif
