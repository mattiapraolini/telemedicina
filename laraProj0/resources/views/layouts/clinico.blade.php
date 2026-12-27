<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>TELEMEDICINA | Clinico - @yield('title', 'Home')</title>
        <script src="https://kit.fontawesome.com/b60926b12b.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
        @show
        @section('scripts')
        @show
    </head>
    <body>
        <nav id="grid-nav">
            @include('layouts/_navbarPublic')
        </nav>
        <aside class="sidebar">
            @include('layouts/_sidebarClinico')   
        </aside>
        <section class="auth-content">
            @yield('content')
        </section>{{--
        <footer id="footer-container">
            @include('layouts/copyright')
        </footer>  --}}    
    </body>
</html>