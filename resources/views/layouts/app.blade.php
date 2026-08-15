<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{config('app.name', 'THMS')}}</title>
        <link rel="icon" type="image/x-icon" href="{{asset('../images/favicon/favicon.ico')}}">
        <link rel="stylesheet" href="{{asset('../css/bootstrap5.1/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{ asset('../css/bootstrap5.1/dashboard.css') }}">
        <link rel="stylesheet" type="text/css" href="{{asset('../css/datatables/jquery.dataTables.min.css')}}">
        <link type="text/css" rel="stylesheet" href="{{ asset('../css/font-awesome/css/fontawesome.css') }}">
        <link type="text/css" rel="stylesheet" href="{{ asset('../css/font-awesome/css/brands.css') }}">
        <link type="text/css" rel="stylesheet" href="{{ asset('../css/font-awesome/css/solid.css') }}">
        <link type="text/css" rel="stylesheet" href="{{ asset('../css/sweetalert2/sweetalert2.min.css') }}">
        <link type="text/css" rel="stylesheet" href="{{ asset('../css/sweetalert2/animate.min.css') }}">
        <link rel="stylesheet" href="{{asset('../css/mystyle/style.css')}}">
        <link href='https://fonts.googleapis.com/css?family=Roboto' rel='stylesheet'>
        <link href="https://fonts.googleapis.com/css2?family=Lobster&display=swap" rel="stylesheet">
</head>
    <body>
        <div id="app">
            @include('inc.navbar')
            @include('inc.sidebar')
            <main id="main-app" class="col-md-10s col-lg-10s ms-sm-autos p-2 shrink-main-content">
                @yield('content')
            </main>
        </div>
        <script src="{{asset('../js/app.js')}}"></script>
        <script src="{{asset('../js/bootstrap5.1/bootstrap.bundle.min.js')}}"></script>
        <script>
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
            $(document).on('click', '#btn_hamburger_menu', function() {
                $('#sidebarMenu').toggleClass('show-sidebar');
                $('#sidebarMenu').toggleClass('hide-sidebar');
                $('#main-app').toggleClass('shrink-main-content');
                $('#main-app').toggleClass('stretch-main-content');
            });
            $(document).on('click', '#btn_sidebar_toggler', function() {
                $('#navbar_brand').toggleClass('hide-sidebar');
                $('#navbar_brand').toggleClass('show-sidebar');
                $('#sidebarMenu').toggleClass('hide-sidebar');
                $('#sidebarMenu').toggleClass('show-sidebar');
                $('#main-app').toggleClass('shrink-main-content');
                $('#main-app').toggleClass('stretch-main-content');
                $('.fixed-bottom').toggleClass('shrink-main-content');
                $('.fixed-bottom').toggleClass('stretch-main-content');
            });
        </script>
    </body>
</html>
