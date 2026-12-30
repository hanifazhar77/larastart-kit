<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $title ?? 'Dashboard' }} &mdash; Tabler</title>

    <!-- CSS files -->
    <link href="{{ asset('dist/css/tabler.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/tabler-vendors.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('dist/css/tabler-icons.min.css') }}" rel="stylesheet" />

    @stack('style')
</head>

<body>
    <script src="{{ asset('dist/js/tabler-theme.min.js') }}"></script>
    <div class="page">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Navbar -->
        @include('components.header')

        <div class="page-wrapper">
            @isset($content)
                {{ $content }}
            @endisset

            @include('components.footer')
        </div>
    </div>

    <!-- Libs JS -->
    <script src="{{ asset('dist/js/tabler.min.js') }}" defer></script>

    @stack('scripts')
</body>

</html>
