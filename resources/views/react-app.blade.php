<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <link rel="shortcut icon" href="/favicon.png" type="image/x-icon">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body class="h-full">
    <div id="app"></div>
    @routes
    @viteReactRefresh
    @vite('frontend/App.jsx')
</body>

</html>
