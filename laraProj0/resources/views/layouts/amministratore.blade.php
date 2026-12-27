<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>TELEMEDICINA | Amministratore - @yield('title', 'Home')</title>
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
            @include('layouts/_sidebarAmministratore')   
        </aside>
        <section class="auth-content">
            @yield('content')
        </section>{{--
        <footer id="copyright-container">
            @include('layouts/copyright')
        </footer> --}}     
    </body>
</html>