@php
    $paths = [
        'dashboard'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'orphans'=>'M4 12a8 8 0 1 0 16 0 8 8 0 1 0-16 0 M9 11v.5 M15 11v.5 M9.5 15q2.5 2 5 0 M12 4q-3 4 1 3 M4 10q-5 2 0 4 M20 10q5 2 0 4',
        'sponsors'=>'M3 20v-2a5 5 0 0 1 5-5h3a5 5 0 0 1 5 5v2 M6 7a3.5 3.5 0 1 0 7 0 3.5 3.5 0 1 0-7 0 M16 4q5 3 0 6 M18 14q4 1 3 6',
        'sponsorships'=>'M12 21 4 13C-2 6 6 0 12 7c6-7 14-1 8 6z M8 12h2l1-2 2 5 1-3h2',
        'needs'=>'M8 5H5v16h14V5h-3 M9 3h6v4H9z M8 12h8 M8 16h5',
        'aids'=>'M3 8h18v4H3z M5 12v9h14v-9 M12 8v13 M12 8C0 8 8-4 12 8c12 0 4-12 0 0',
        'reports'=>'M3 3v18h18 M8 16v-5 M13 16V5 M18 16V9',
        'assistant'=>'M4 4h16v12h-9l-5 5v-5H4z M8 10h1 M12 10h1 M16 10h1',
        'logout'=>'M14 4H4v16h10 M10 12h11l-4-4 M21 12l-4 4',
        'calendar'=>'M4 5h16v16H4z M4 10h16 M8 3v4 M16 3v4 M8 14h1 M12 14h1 M16 14h1 M8 17h1 M12 17h1',
        'arrow'=>'M20 12H4l6 6 M4 12l6-6',
        'add'=>'M12 5v14 M5 12h14',
        'menu'=>'M3 6h18 M3 12h18 M3 18h18',
        'lock'=>'M5 10h14v11H5z M8 10V7a4 4 0 0 1 8 0v3 M12 14v3',
        'ok'=>'M4 12l5 5L20 6',
        'empty'=>'M3 13l4-9h10l4 9v7H3z M3 13h5l2 3h4l2-3h5',
    ];
@endphp
<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paths[$icon] }}"/></svg>
