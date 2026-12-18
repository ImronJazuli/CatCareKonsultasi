<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Workspace Kasir — {{ config('app.name', 'Cat Care Konsultasi') }}</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='16' fill='%236e56cf'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-size='18' fill='white'%3E🐾%3C/text%3E%3C/svg%3E" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" />

    @vite(['resources/css/app.css', 'resources/js/kasir.tsx'])
</head>
<body class="antialiased">
    <div id="corbel-kasir-root"></div>
    <script id="corbel-kasir-data" type="application/json">@json($bootstrapData)</script>
</body>
</html>
