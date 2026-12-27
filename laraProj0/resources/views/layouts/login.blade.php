<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8">
        <title>TELEMEDICINA | @yield('title', 'Accedi')</title>
        <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
        
    </head>
    <body id="body-public">
        <nav id="grid-nav">
            @include('layouts/_navbarPublic')
        </nav>
        <section id="login-grid">
            @yield('content')
        </section>{{--
        <div id="copyright-container"> 
            @include('layouts/copyright')
        </div>     --}}  
    </body>
</html>