<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ $title ?? 'Auth' }} &mdash; ArchitectUI</title>
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="msapplication-tap-highlight" content="no">

    @stack('style')

    <link rel="stylesheet" href="{{ asset('assets/styles/main.css') }}">
</head>

<body>
    <div class="app-container app-theme-white body-tabs-shadow">
        <div class="app-container">
            <div class="h-100 bg-plum-plate bg-animation">
                <div class="d-flex h-100 justify-content-center align-items-center min-vh-100">
                    <div class="mx-auto app-login-box col-md-8 col-lg-5">
                        @isset($content)
                            {{ $content }}
                        @endisset
                        <div class="text-center text-white opacity-8 mt-3">
                            Copyright &copy; {{ date('Y') }} ArchitectUI
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/scripts/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
