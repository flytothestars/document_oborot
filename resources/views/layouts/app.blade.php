<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Моё приложение')</title>

    {{-- Подключение стилей Laravel Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Дополнительные стили для конкретных страниц --}}
    @stack('styles')
</head>
<body class="bg-gray-100">

    <!-- <div id="app"></div> -->
    {{-- Верхнее меню / header --}}
    @include('layouts.header')

    <main class="container mx-auto mt-6">
        @yield('content')
    </main>

    {{-- Нижний меню / footer --}}
    @include('layouts.footer')

    {{-- Скрипты для отдельных страниц --}}
    @stack('scripts')

</body>
</html>
