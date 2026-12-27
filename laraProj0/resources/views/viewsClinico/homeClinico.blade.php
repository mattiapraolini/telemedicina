@extends('layouts.clinico')

@section('title', 'Home')

@section('content')

<div class = "notifiche">
   <div id= "new-msg">
        @if($numeroMessaggiNonLetti > 0)
            @if($numeroMessaggiNonLetti == 1)
                <p>
                    Hai {{$numeroMessaggiNonLetti}} nuovo messaggio ricevuto !!
                </p> 
            @else
                <p>
                    Hai {{$numeroMessaggiNonLetti}} nuovi messaggi ricevuti !!
                </p>
            @endif
        @endif
    </div>
</div>

<h1>Benvenuto {{ Auth::user()->name }} {{ Auth::user()->surname }}</h1>
<h2>Accesso effettuato come clinico.</h2>


<div id="static-benv-container">
    <div class="static-benv-cell"><p>Benvenuto nella tua area riservata, progettata per supportarti nella gestione e nel monitoraggio dei tuoi pazienti. Qui troverai tutti gli strumenti necessari per offrire un’assistenza sanitaria di alta qualità, facilitando l’accesso alle informazioni cliniche e migliorando la comunicazione con i pazienti.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/clinico/benvClin_img1.png') }}" alt="benvClin-img1"></div>
    <div class="static-benv-cell"><img src="{{ asset('images/clinico/benvClin_img2.png') }}" alt="benvClin-img2"></div>  
    <div class="static-benv-cell"><p>Nella sezione "I tuoi dati", potrai visualizzare e aggiornare le tue informazioni professionali, assicurandoti di essere sempre preparato e organizzato per fornire le cure migliori. La sezione "Pazienti" ti permette di accedere rapidamente alle cartelle cliniche, monitorando lo stato di salute dei tuoi pazienti e gestendo i loro trattamenti in modo efficiente.</p></div>
    <div class="static-benv-cell"><p>Attraverso la sezione "Messaggi", puoi mantenere una comunicazione diretta e tempestiva con i tuoi pazienti, rispondendo alle loro domande e fornendo consulenze mediche in modo rapido e sicuro. La nostra piattaforma è pensata per semplificare il tuo lavoro quotidiano, permettendoti di concentrarti su ciò che è più importante: la salute e il benessere dei tuoi pazienti.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/clinico/benvClin_img3.png') }}" alt="benvClin-img3"></div>
</div>
@endsection