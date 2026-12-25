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
    'box' => 'M21 8v8a2 2 0 0 1-1 1.700l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.700l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8ZM3.300 7 12 12l8.700-5M12 22V12',
    'mail' => 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2ZM22 7l-9 5.700a2 2 0 0 1-2 0L2 7',
    'print' => 'M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 9V3h12v6M6 14h12v7H6Z',
    'download' => 'M12 3v12M7 10l5 5 5-5M4 21h16',
    'logout' => 'M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9',
    'sliders' => 'M4 6h8M16 6h4M4 12h2M10 12h10M4 18h10M18 18h2M14 4v4M8 10v4M16 16v4',
    'store' => 'M3 9l1.500-5h15L21 9M4 9v11h16V9M9 20v-6h6v6',
])
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->class('size-[18px] shrink-0') }}><path d="{{ $paths[$name] }}"/></svg>
