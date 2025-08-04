<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BIVACO</title>
    @vite('resources/css/app.css')
    @yield('custom_css')
</head>

<body>
    <div class=" bg-gray-100 flex w-full">
        @include('layouts.side_bar')
        @yield('main_contents')
        @yield('page_js')
    </div>
</body>

</html>
