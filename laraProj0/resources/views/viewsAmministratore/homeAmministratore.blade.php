@extends('layouts.amministratore')

@section('title', 'Home')

@section('content')
<h1>Benvenuto {{ Auth::user()->name }} {{ Auth::user()->surname }}</h1>
<h2>Accesso effettuato come amministratore.</h2>
<div id="static-benv-container">
    <div class="static-benv-cell"><p>Benvenuto nella tua area amministrativa. Questa piattaforma è progettata per darti pieno controllo e supervisione su tutti gli aspetti della gestione sanitaria. Grazie a strumenti avanzati e una panoramica completa, potrai garantire un'efficace organizzazione e un servizio di qualità ai pazienti.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/amministratore/benvAmm_img1.png') }}" alt="benvAmm-img1"></div>
    <div class="static-benv-cell"><img src="{{ asset('images/amministratore/benvAmm_img2.png') }}" alt="benvAmm-img2"></div>  
    <div class="static-benv-cell"><p>Nella sezione "Pazienti", potrai gestire e monitorare le informazioni personali e cliniche di tutti i nostri utenti, assicurando che i dati siano sempre aggiornati e accurati. La sezione "Clinici" ti permette di coordinare e supportare il lavoro dei nostri professionisti sanitari, facilitando la comunicazione e la collaborazione.</p></div>
    <div class="static-benv-cell"><p>Attraverso "Disturbi" e "Strumenti Terapeutici", potrai analizzare e intervenire sui vari sintomi e trattamenti, ottimizzando le cure fornite. La sezione "Statistiche" ti offre una visione dettagliata delle performance e delle attività, aiutandoti a prendere decisioni informate e strategiche. Infine, le "FAQ" ti forniranno tutte le risposte e le informazioni necessarie per un utilizzo ottimale della piattaforma.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/amministratore/benvAmm_img3.png') }}" alt="benvAmm-img3"></div>
</div>
@endsection