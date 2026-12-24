@props(['image', 'shadow' => true])
{{-- Tile bergaris lapangan; baju tanpa latar diletakkan di atasnya, foto mengisi penuh. --}}
<div {{ $attributes->class('relative overflow-hidden bg-mist') }}>
    <svg class="absolute inset-0 size-full" preserveAspectRatio="none" viewBox="0 0 100 100" aria-hidden="true"><path d="M0 72H100M30 72V100" stroke="#fff" stroke-width="3" vector-effect="non-scaling-stroke" fill="none"/></svg>
    @if (! $image)
        <p class="absolute inset-0 flex items-center justify-center text-sm text-muted">Belum ada foto</p>
    @elseif ($image->isCutout())
        <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" loading="lazy" @class(['absolute inset-0 size-full object-contain p-[9%]', 'late-sun' => $shadow])>
    @else
        <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" loading="lazy" class="absolute inset-0 size-full object-cover">
    @endif
</div>
