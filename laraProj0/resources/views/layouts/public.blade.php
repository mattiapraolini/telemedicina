<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>TELEMEDICINA | @yield('title', 'Home')</title>
        <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
        <script src="https://kit.fontawesome.com/b60926b12b.js" crossorigin="anonymous"></script>
        @show
        @section('scripts')
        @show
    </head>
    <body id="body-public">
        <nav id="grid-nav" style="z-index: 1">
            @include('layouts/_navbarPublic')
        </nav>
        <section id="section-container">
            @yield('content')
        </section>
        <footer id="footer-container">
            @include('layouts/footerHome')
        </footer>       
    </body>
</html>