<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Zono admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Zono admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vishwakarma Gifts Admin</title>
    <!-- Google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/font-awesome.css')}}">

    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/slick.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/slick-theme.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/scrollbar.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/select2.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/animate.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/datatables.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/owlcarousel.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/jsgrid.css')}}">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/vendors/bootstrap.css')}}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/style.css')}}">
    <link id="color" rel="stylesheet" href="{{ asset('backend/css/color-1.css')}}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/responsive.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/css/developer.css')}}">


    <link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/24.7.0/build/css/intlTelInput.min.css" />

    <script src="{{ asset('js/frontend/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/frontend/jquery.validate.min.js') }}"></script>


</head>

<body>

    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        @include('backend.includes.header')
        <div class="page-body-wrapper">
            @include('backend.includes.sidebar')
            <div class="page-body">
                @yield('content')
                @include('backend.layouts.modal')
            </div>
        </div>

        <!-- Content Wrapper. Contains page content -->

        @include('backend.includes.footer')

    </div>
    <script src="{{ asset('backend/js/jquery.min.js')}}"></script>
    <script src="{{ asset('backend/js/bootstrap/bootstrap.bundle.min.js')}}"></script>

    <script src="{{ asset('backend/js/icons/feather-icon/feather.min.js')}}"></script>
    <script src="{{ asset('backend/js/icons/feather-icon/feather-icon.js')}}"></script>
    <!-- scrollbar js-->
    <script src="{{ asset('backend/js/scrollbar/simplebar.js')}}"></script>
    <script src="{{ asset('backend/js/scrollbar/custom.js')}}"></script>
    <!-- Sidebar jquery-->
    <script src="{{ asset('backend/js/config.js')}}"></script>
    <script src="{{ asset('backend/js/script.js')}}"></script>
    <!-- Plugins JS start-->
    <script src="{{ asset('backend/js/sidebar-menu.js')}}"></script>
    <script src="{{ asset('backend/js/sidebar-pin.js')}}"></script>
    <script src="{{ asset('backend/js/editor/ckeditor/ckeditor.js')}}"></script>
    <script src="{{ asset('backend/js/editor/ckeditor/adapters/jquery.js')}}"></script>
    <script src="{{ asset('backend/js/select2/select2.full.min.js')}}"></script>
    <script src="{{ asset('backend/js/select2/select2-custom.js')}}"></script>
    <script src="{{ asset('backend/js/slick/slick.min.js')}}"></script>
    <script src="{{ asset('backend/js/slick/slick.js')}}"></script>
    <script src="{{ asset('backend/js/header-slick.js')}}"></script>
    <script src="{{ asset('backend/js/tooltip-init.js')}}"></script>
    <script src="{{ asset('backend/js/email-app.js')}}"></script>
    {{-- <script src="{{ asset('backend/js/dashboard/default.js')}}"></script> --}}
    <script src="{{ asset('backend/js/jsgrid/jsgrid.js')}}"></script>



    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="{{ asset('backend/js/script.js')}}"></script>
    <script src="{{ asset('backend/js/developer.js') }}" defer></script>




</body>

</html>
