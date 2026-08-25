<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LA Foreclosure Attorneys')</title>
    <meta name="description" content="@yield('meta_description', 'Los Angeles foreclosure information and attorney access')">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png?v=01') }}" onerror="this.href='{{ asset('favicon.png') }}'">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #06283f; --green: #47775c; --ink: #102434; --muted: #5c6870; --paper: #f8f7f3; --line: #d9ddd8;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: clip;
        }

        body {
            background: var(--paper); color: var(--ink); font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .shell { width: min(1180px, calc(100% - 40px)); margin-inline: auto; }

        img {
            max-width: 100%;
        }
    </style>
    @yield('page_css')
</head>

<body>
    @include('frontend.layouts.header')

    <main>
        @yield('content')
    </main>

    @include('frontend.layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    @yield('page_js')
</body>

</html>
