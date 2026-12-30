<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title ?? 'Dashboard' }} &mdash; ArchitectUI</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="msapplication-tap-highlight" content="no">

    @stack('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/main.css') }}">
</head>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-sidebar fixed-header">
        @include('components.header')

        <div class="app-main">
            @include('components.sidebar')

            <div class="app-main__outer">
                <div class="app-main__inner">
                    @isset($content)
                        {{ $content }}
                    @endisset
                </div>

                @include('components.footer')
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/scripts/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
