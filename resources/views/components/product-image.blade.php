@props(['image'])
@if ($image)
    <img src="{{ $image->url() }}" alt="{{ $image->alt_text }}" {{ $attributes->class('aspect-4/5 w-full bg-line object-cover') }}>
@else
    <div {{ $attributes->class('flex aspect-4/5 w-full items-center justify-center bg-line text-sm text-muted') }}>Belum ada foto</div>
@endif
