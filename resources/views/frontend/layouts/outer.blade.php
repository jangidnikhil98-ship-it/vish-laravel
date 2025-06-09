<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vishwakarma Gifts</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}">
    <title>{{ config('app.name', 'Vishwakarma Gifts') }}</title>
    <link href="{{ asset('css/frontend/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend/toastr.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend/select2.min.css') }}" rel="stylesheet">


    <link href="{{ asset('css/outer/custom.css') }}" rel="stylesheet">
    
    <link href="{{ asset('css/outer/tab.css') }}" rel="stylesheet">
    <link href="{{ asset('css/outer/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/outer/mobile.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css" />   
    
    <link href="{{ asset('css/frontend/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend/owl.theme.default.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/24.7.0/build/css/intlTelInput.min.css" />

    <script src="{{ asset('js/frontend/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/frontend/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/frontend/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('js/frontend/toastr.min.js') }}"></script>
    <script src="{{ asset('js/frontend/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/frontend/intlTelInput.min.js') }}"></script>
    <script src="{{ asset('js/frontend/select2.min.js') }}"></script>

</head>

<body>
    @include('frontend.includes.header')
    @yield('content')
    @yield('myjsfile')
    @include('frontend.includes.footer')
</body>

</html>