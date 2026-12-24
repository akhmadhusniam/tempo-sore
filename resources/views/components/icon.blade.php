@props(['name'])
@php($paths = [
    'menu' => 'M4 6h16M4 12h16M4 18h16',
    'search' => 'M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0ZM21 21l-4.3-4.3',
    'bag' => 'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4ZM3 6h18M16 10a4 4 0 0 1-8 0',
    'user' => 'M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
    'check' => 'M20 6 9 17l-5-5',
    'minus' => 'M5 12h14',
    'plus' => 'M5 12h14M12 5v14',
    'chevron' => 'm6 9 6 6 6-6',
    'chart' => 'M3 3v16a2 2 0 0 0 2 2h16M8 17v-4M13 17V7M18 17v-7',
    'receipt' => 'M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1ZM8 8h8M8 12h8M8 16h5',
    'shirt' => 'M20.4 3.5 16 2a4 4 0 0 1-8 0L3.6 3.5a2 2 0 0 0-1.3 2.2l.6 3.5a1 1 0 0 0 1 .8H6v10a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V10h2.200a1 1 0 0 0 1-.8l.6-3.500a2 2 0 0 0-1.400-2.200Z',
    'clock' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM12 6v6l4 2',
    'logout' => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
    'store' => 'M3 9l1.500-5h15L21 9M4 9v11h16V9M9 20v-6h6v6',
])
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->class('size-[18px] shrink-0') }}><path d="{{ $paths[$name] }}"/></svg>
