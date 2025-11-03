<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Antrian RS')</title>
    @livewireStyles
    <link rel="stylesheet" href="{{ asset('css/pasien.css') }}">
    @stack('styles')
</head>
<body>
    @yield('content')
    @livewireScripts
    @stack('scripts')
</body>
</html>
