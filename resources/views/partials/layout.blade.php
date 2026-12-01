<!DOCTYPE html>
<html lang="en" data-theme="dracula">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">

    @include('partials.nav')

    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        @yield('content')
    </main>
</body>
</html>
