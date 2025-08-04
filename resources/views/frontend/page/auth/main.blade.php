<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $title ?? env('APP_NAME') }}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="{{ asset('backend-assets/media/logos/logo-geo.png') }}">
    <link rel="shortcut icon" href="{{ asset('backend-assets/media/logos/logo-geo.png') }}" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap Select CSS (Versi Stabil untuk Bootstrap 4) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/css/bootstrap-select.min.css"
        rel="stylesheet" />

    <!-- Tempus Dominus Bootstrap 4 CSS -->
    <link href="{{ asset('fe-assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('fe-assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fe-assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('fe-assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('fe-assets/css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>

<body>
    @include('frontend.page.auth.navbar')

    @yield('content')

    @include('frontend.page.auth.footer')


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap 4 JS -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap Select JS (Versi Stabil untuk Bootstrap 4) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js"></script>

    <!-- Tempus Dominus Bootstrap 4 JS -->
    <script src="{{ asset('fe-assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <script src="{{ asset('fe-assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('fe-assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('fe-assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('fe-assets/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('fe-assets/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    @stack('scripts')

    <!-- Template Javascript -->
    <script src="{{ asset('fe-assets/js/main.js') }}"></script>
</body>

</html>
