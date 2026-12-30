<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'سند') - سند</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f0f7f4; color: #333; }
        .app { display: flex; min-height: 100vh; }
        aside { width: 240px; flex-shrink: 0; background: #176b52; color: white; padding: 20px 14px; }
        aside h2 { text-align: center; margin: 8px 0 28px; }
        aside ul { list-style: none; padding: 0; margin: 0; }
        aside li { margin-bottom: 6px; border-radius: 6px; }
        aside li:hover { background: #298569; }
        aside a { display: block; padding: 13px 12px; color: white; text-decoration: none; }
        main { flex: 1; min-width: 0; padding: 30px; }
        h1 { color: #176b52; margin-top: 0; }
        .page-header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 20px; }
        .button, button { display: inline-block; background: #176b52; color: white; padding: 10px 16px; border: 0; border-radius: 6px; text-decoration: none; cursor: pointer; }
        button:disabled { background: #9aa9a4; color: #f4f4f4; cursor: not-allowed; opacity: .8; }
        .button.secondary { background: #6c757d; }
        .table-container { overflow-x: auto; background: white; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th, td { padding: 13px; border: 1px solid #ddd; text-align: center; }
        th { background: #176b52; color: white; }
        td a { color: #176b52; text-decoration: none; margin: 0 4px; }
        .card-grid { display: grid; grid-template-columns: repeat(4, minmax(150px, 1fr)); gap: 18px; }
        .card { background: white; padding: 22px; border-radius: 10px; text-align: center; box-shadow: 0 3px 10px #00000015; border-top: 4px solid #176b52; }
        .card h2 { color: #176b52; font-size: 32px; margin: 10px 0 0; }
        .form-card, .details { background: white; max-width: 650px; margin: auto; padding: 28px; border-radius: 12px; box-shadow: 0 4px 15px #00000015; }
        label { display: block; font-weight: bold; margin-top: 14px; }
        input, select, textarea { width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        @media (max-width: 768px) { .app { display: block; } aside { width: 100%; padding: 12px; } aside h2 { margin: 5px 0 10px; } aside ul { display: grid; grid-template-columns: repeat(2, 1fr); gap: 4px; } aside li { margin: 0; } aside a { padding: 10px 8px; font-size: 14px; } main { padding: 18px 12px; } .page-header { align-items: flex-start; flex-direction: column; } .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } .card { padding: 15px 8px; } }
    </style>
    @yield('styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')
        <main>@yield('content')</main>
    </div>
</body>
</html>
