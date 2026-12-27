@extends('layouts.public')

@section('title', 'Servizi')

@section('content')
<div id="static-container">
    <div class="static-image">
        <img src="{{ asset('images/home/telemedicina_servizipage.jpg') }}" alt="telemedicina-servizi" class="img-resolution">
    </div>
    <div class="static-descrizione">
        <h1>SERVIZI:</h1>
            <p>La pagina offre la possibilit&agrave; di poter fornire al paziente un contatto telematico con il proprio clinico. I nostri clinici si suddividono in medici e fisioterapisti a seconda del disturbo di cui è affetto un paziente. 
            La pagina d&agrave; la possibilit&agrave; al clinico di  poter registrare e gestire i dati dei pazienti di cui si occupa accendendo alla funzionalit&agrave; login. 
            Accedendo alla funzionalit&agrave; di login viene data la possibilit&agrave; anche ai pazienti di poter effettuare la procedura di accesso inserendo le credenziali che il clinico ha fornito nella fase di registrazione, per poi inserire l’evento di cui soffre. 
            Inoltre &egrave; presente una funzione messaggistica che permette al paziente di potersi relazionare con il proprio clinico e a quest’ultimo di interfacciuarsi con tutti i suoi pazienti.
        </p>
    </div>
<div id="static-container">
@endsection