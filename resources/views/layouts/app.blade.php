<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Manajemen Tugas') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dark-theme text-gray-200 min-h-screen">
    @include('layouts.header')
    <div class="flex">
        @include('layouts.sidebar')
        <main class="flex-1 p-6 bg-dark-900">
            @yield('content')
        </main>
    </div>
    @include('layouts.footer')
</body>
</html>
