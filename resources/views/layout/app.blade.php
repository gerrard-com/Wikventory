<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0e09">
    <title>@yield('title', 'Dashboard Admin') · Wikventory</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    @vite('resources/js/app.js')
    <script src="{{ asset('js/admin-dashboard.js') }}" defer></script>
</head>
<body>
    <div class="admin-app">
        @include('components.admin.sidebar')

        <div class="admin-main">
            @include('components.admin.navbar')

            <main class="admin-content" id="main-content">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
