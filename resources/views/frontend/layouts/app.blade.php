<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WBNP9RRV');
    </script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vishwakarma Gifts</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}">
    <title>{{ config('app.name', 'vishwakarmagifts') }}</title>
    <link href="{{ asset('css/frontend/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend/toastr.min.css') }}" rel="stylesheet">

    @if (Route::is('frontend.index'))
    <link href="{{ asset('css/frontend/indexpage.css') }}" rel="stylesheet">
    @else
    <link href="{{ asset('css/frontend/style.css') }}" rel="stylesheet">
    @endif
    <link href="{{ asset('css/frontend/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/frontend/owl.theme.default.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/24.7.0/build/css/intlTelInput.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <script src="{{ asset('js/frontend/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/frontend/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/frontend/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('js/frontend/toastr.min.js') }}"></script>
    <script src="{{ asset('js/frontend/owl.carousel.min.js') }}"></script>
</head>


<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WBNP9RRV" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    @include('frontend.includes.header')
    @yield('content')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @yield('myjsfile')
    @include('frontend.includes.footer')
    <script>
        function redirectToUrl(url) {
            if (url) {
                window.location.href = url;
            } else {
                console.error("URL is not provided!");
            }
        }
    </script>

    <a href="https://wa.me/918824942813?text=Hello%20there!"
        target="_blank"
        class="whatsapp-float"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (Required for slider) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>