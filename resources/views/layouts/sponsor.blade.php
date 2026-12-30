<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'بوابة الكفيل') - سند</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f0f7f4; color: #333; }
        .sponsor-app { display: flex; min-height: 100vh; }
        .sponsor-sidebar { width: 240px; flex-shrink: 0; background: #176b52; color: white; padding: 20px 14px; }
        .sponsor-sidebar h2 { text-align: center; margin: 8px 0 28px; }
        .sponsor-sidebar p { text-align: center; color: #d8f0e7; font-size: 14px; }
        .sponsor-sidebar ul { list-style: none; padding: 0; margin: 25px 0 0; }
        .sponsor-sidebar li { margin-bottom: 6px; border-radius: 6px; }
        .sponsor-sidebar li:hover { background: #298569; }
        .sponsor-sidebar a { display: block; padding: 13px 12px; color: white; text-decoration: none; }
        .sponsor-main { flex: 1; min-width: 0; padding: 30px; }
        h1 { color: #176b52; margin-top: 0; }
        .page-header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 20px; }
        .table-container { overflow-x: auto; background: white; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th, td { padding: 13px; border: 1px solid #ddd; text-align: center; }
        th { background: #176b52; color: white; }
        td a { color: #176b52; text-decoration: none; margin: 0 4px; }
        .card-grid { display: grid; grid-template-columns: repeat(4, minmax(150px, 1fr)); gap: 18px; }
        .card { background: white; padding: 22px; border-radius: 10px; text-align: center; box-shadow: 0 3px 10px #00000015; border-top: 4px solid #176b52; }
        .card h2 { color: #176b52; font-size: 32px; margin: 10px 0 0; }
        .details { background: white; max-width: 700px; margin: auto; padding: 28px; border-radius: 12px; box-shadow: 0 4px 15px #00000015; }
        .notice { background: #e6f4ee; border-right: 4px solid #176b52; padding: 12px 15px; margin-bottom: 20px; }
        @media (max-width: 768px) { .sponsor-app { display: block; } .sponsor-sidebar { width: 100%; padding: 12px; } .sponsor-sidebar h2 { margin: 5px 0 8px; } .sponsor-sidebar p { margin: 5px; } .sponsor-sidebar ul { display: grid; grid-template-columns: repeat(2, 1fr); gap: 4px; margin-top: 12px; } .sponsor-sidebar li { margin: 0; } .sponsor-sidebar a { padding: 10px 8px; font-size: 14px; } .sponsor-main { padding: 18px 12px; } .page-header { align-items: flex-start; flex-direction: column; } .card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } .card { padding: 15px 8px; } }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sponsor-app">
        @include('partials.sponsor-sidebar')
        <main class="sponsor-main">@yield('content')</main>
    </div>
</body>
</html>
