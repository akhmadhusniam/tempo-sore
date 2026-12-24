@props(['x', 'y', 'r' => 17])
<g transform="translate({{ $x }} {{ $y }})">
    <ellipse cx="{{ $r * 1.1 }}" cy="{{ $r * 1.3 }}" rx="{{ $r * 1.35 }}" ry="{{ $r * 0.75 }}" fill="#091c3a" opacity=".34" transform="rotate(50 {{ $r * 1.1 }} {{ $r * 1.3 }})"/>
    <circle r="{{ $r }}" fill="#dcf04a"/>
    <path d="M{{ -$r * 0.85 }} {{ -$r * 0.5 }}Q0 0 {{ -$r * 0.5 }} {{ $r * 0.85 }}M{{ $r * 0.5 }} {{ -$r * 0.85 }}Q0 0 {{ $r * 0.85 }} {{ $r * 0.5 }}" fill="none" stroke="#fff" stroke-width="{{ $r * 0.13 }}"/>
</g>
