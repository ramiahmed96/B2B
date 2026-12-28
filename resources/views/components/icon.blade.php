@props(['name' => 'grid', 'size' => 24])
@php
    $paths = [
        'leaf' => '<path d="M4 20c0-8 6-14 16-15 1 10-5 16-13 16"/><path d="M4 20c4-4 8-7 13-9"/>',
        'jar' => '<path d="M7 8h10v9a4 4 0 0 1-4 4h-2a4 4 0 0 1-4-4z"/><path d="M6 8V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2"/><path d="M9 12h6"/>',
        'spool' => '<circle cx="12" cy="12" r="8"/><path d="M12 4v16M4 12h16"/><path d="M7 7l10 10"/>',
        'bricks' => '<path d="M3 10h18M3 15h18M3 20h18"/><path d="M8 5v5M16 10v5M8 15v5"/><path d="M3 5h18"/>',
        'flask' => '<path d="M9 3h6v5l4 8a3 3 0 0 1-3 4H8a3 3 0 0 1-3-4l4-8z"/><path d="M7 14h10"/>',
        'vase' => '<path d="M8 3h8l-1 5c2 2 3 4 3 6a6 6 0 0 1-12 0c0-2 1-4 3-6z"/><path d="M9 18h6"/>',
        'gear' => '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/>',
        'box' => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
        'shoe' => '<path d="M3 16h13l3-3 2 1v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 16V9l3-1 2 3h5"/>',
        'bottle' => '<path d="M10 3h4v3l2 3v10a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2V9l2-3z"/><path d="M9 13h6"/>',
        'shield' => '<path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'truck' => '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'file' => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/><path d="M9 13h6M9 17h4"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 3-5 6-5s6 2 6 5"/><path d="M16 6a3 3 0 0 1 0 6M17 20c0-2-1-4-2-5"/>',
        'chart' => '<path d="M4 20V6M4 20h16"/><path d="M8 16v-4M12 16V8M16 16v-6"/>',
        'layers' => '<path d="M12 3l8 4-8 4-8-4z"/><path d="M4 12l8 4 8-4M4 17l8 4 8-4"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>',
        'arrow' => '<path d="M5 12h13M13 6l6 6-6 6"/>',
        'check' => '<path d="M5 12l4 4 10-10"/>',
        'grid' => '<path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'spark' => '<path d="M12 3l2 6 6 2-6 2-2 6-2-6-6-2 6-2z"/>',
        'lock' => '<rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'flag' => '<path d="M6 21V4h11l-2 4 2 4H6"/>',
    ];
    $path = $paths[$name] ?? $paths['grid'];
@endphp
<svg {{ $attributes->merge(['class' => 'icon']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $path !!}</svg>
