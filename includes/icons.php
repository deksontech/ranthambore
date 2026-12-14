<?php
/** Simple line icons (24×24, stroke = currentColor). Usage: icon('pool') */
function icon(string $name, string $label = ''): string
{
    static $paths = [
        'pool'    => '<path d="M3 17c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0M3 21c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0M8 14V5a2 2 0 0 1 4 0M16 14V5a2 2 0 0 0-4 0M8 8h8M8 11h8"/>',
        'dining'  => '<path d="M7 3v8M5 3v5a2 2 0 0 0 4 0V3M7 11v10M17 3c-2 1-3 3.5-3 7h3v11"/>',
        'wifi'    => '<path d="M2 9a15 15 0 0 1 20 0M5.5 12.5a10 10 0 0 1 13 0M9 16a5 5 0 0 1 6 0"/><circle cx="12" cy="19.5" r="1"/>',
        'ac'      => '<rect x="3" y="4" width="18" height="8" rx="2"/><path d="M7 9h10M8 15v2M12 15v4M16 15v2"/>',
        'bath'    => '<path d="M4 12h16v3a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM6 12V5a2 2 0 0 1 3.5-1.3M7 20l-1 2M17 20l1 2"/>',
        'bed'     => '<path d="M3 18V7M3 13h18v5M21 18v-3a2 2 0 0 0-2-2H10v0M6 11a2 2 0 1 0 0-.01"/>',
        'sofa'    => '<path d="M5 11V8a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v3M3 13a2 2 0 0 1 4 0v2h10v-2a2 2 0 0 1 4 0v5H3zM5 18v2M19 18v2"/>',
        'door'    => '<path d="M5 21V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v17M3 21h18M15 12h.01"/>',
        'users'   => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6.5 6.5 0 0 1 3.5 6"/>',
        'jeep'    => '<path d="M3 16V11l2-5h9l2 5h3a2 2 0 0 1 2 2v3M3 16h18M5 11h11"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>',
        'fire'    => '<path d="M12 3c1 3 5 5 5 10a5 5 0 0 1-10 0c0-2 1-3.5 2-4.5.3 1.6 1 2.5 2 3 0-3-.5-5.5 1-8.5zM5 21h14"/>',
        'leaf'    => '<path d="M5 19c0-9 6-14 15-14 0 9-5 15-14 15M5 19l7-7"/>',
        'boat'    => '<path d="M3 15h18l-2 4H5zM12 4v11M12 5l6 8h-6"/><path d="M2 21c2 .8 4 .8 6 0s4-.8 6 0 4 .8 6 0" />',
        'fort'    => '<path d="M3 21V9h3V6h3v3h2V6h2v3h2V6h3v3h3v12zM10 21v-4a2 2 0 0 1 4 0v4"/>',
        'pin'     => '<path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/>',
        'phone'   => '<path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L14 12l5 2v3a2 2 0 0 1-2 2A15 15 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'calendar'=> '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'train'   => '<rect x="5" y="3" width="14" height="13" rx="3"/><path d="M5 10h14M9 20l-2 2M15 20l2 2M8 16l-1 4h10l-1-4"/><path d="M9 13h.01M15 13h.01"/>',
        'plane'   => '<path d="M10.5 3.5 12 3l1.5.5L14 10l7 4v2l-7-2-.5 4 2 2v1L12 20l-3.5 1v-1l2-2-.5-4-7 2v-2l7-4z"/>',
        'car'     => '<path d="M4 16V12l2-5h12l2 5v4M4 16h16M4 12h16"/><circle cx="7.5" cy="17" r="1.8"/><circle cx="16.5" cy="17" r="1.8"/>',
        'tv'      => '<rect x="3" y="5" width="18" height="12" rx="1.5"/><path d="M8 21h8M12 17v4"/>',
        'check'   => '<path d="m4 12 5 5L20 6"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ];
    $p = $paths[$name] ?? $paths['check'];
    $aria = $label !== '' ? ' role="img" aria-label="' . htmlspecialchars($label, ENT_QUOTES) . '"' : ' aria-hidden="true"';
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"' . $aria . '>' . $p . '</svg>';
}
