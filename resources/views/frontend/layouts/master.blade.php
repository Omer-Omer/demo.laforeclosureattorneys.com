<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SoCalChinese.com')</title>
    <meta name="description" content="@yield('meta_description', 'Southern California Chinese Community Resource Platform')">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/socal/logo-mark.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --site-ink: #171717;
            --site-muted: #60636b;
            --site-paper: #f7f7f5;
            --site-panel: #ffffff;
            --site-red: #d71920;
            --site-red-dark: #b80f16;
            --site-border: #e3e3e0;
            --site-shadow: 0 10px 28px rgb(0 0 0 / 0.09);
        }

        html,
        body {
            max-width: 100%;
            overflow-x: clip;
        }

        body {
            background: var(--site-paper);
            color: var(--site-ink);
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .app-container {
            width: min(1320px, calc(100% - 40px));
            margin-inline: auto;
        }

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
