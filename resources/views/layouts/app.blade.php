<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Service Provider Directory' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription ?? 'Browse service providers by category. Fast, lightweight directory with provider profiles.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'Service Provider Directory' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Browse service providers by category.' }}">
    <meta name="twitter:card" content="summary">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://placehold.co" crossorigin>

    <!-- Inline critical + global CSS -->
    <style>
        :root {
            --gap: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            margin: 0;
            color: #111;
            background: #fff;
        }

        header {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        .container {
            max-width: 1060px;
            margin: 0 auto;
            padding: 16px;
        }

        .grid {
            display: grid;
            grid-template-columns:1fr;
            gap: var(--gap);
        }

        @media (min-width: 600px) {
            .grid {
                grid-template-columns:repeat(2, 1fr);
            }
        }

        @media (min-width: 960px) {
            .grid {
                grid-template-columns:repeat(3, 1fr);
            }
        }

        .card {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 16px;
            background: #fff;
            color: #111;
        }

        .card h1 {
            font-size: 1.75rem;
            line-height: 1.2;
            margin: 12px 0;
        }

        .card img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 16/9;
            object-fit: contain;
            background: #f3f3f3;
        }

        a {
            text-decoration: none;
            color: #0a58ca;
        }

        a:focus, button:focus, select:focus {
            outline: 2px solid #0a58ca;
            outline-offset: 2px;
        }

        select {
            padding: 10px;
            font-size: 16px;
        }

        nav[role="navigation"] svg {
            width: 1rem;
            height: 1rem;
            display: inline-block;
        }

        .skip {
            position: absolute;
            left: -9999px;
            top: auto;
        }

        .skip:focus {
            left: 8px;
            background: #fff;
            padding: 8px 12px;
            border: 1px solid #0a58ca;
            border-radius: 6px;
        }

        .muted {
            color: #595959;
        }

        /* Index-specific */
        .filter {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
        }

        .filter label {
            min-width: 88px;
        }

        .filter select {
            flex: 1;
        }

        .card-title a {
            display: inline-block;
            padding: 6px 0;
        }
    </style>
</head>
<body>
<a href="#content" class="skip">Skip to content</a>

<header class="container" role="banner">
    <h1 style="margin:0">Service Provider Directory</h1>
</header>

<main id="content" class="container" role="main">
    @yield('content')
</main>

</body>
</html>
