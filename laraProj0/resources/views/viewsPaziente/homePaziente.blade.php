@extends('layouts.paziente')

@section('title', 'Home')

@section('content')

<div class = "notifiche">  
    @if($paziente->nuovaTerapia)
        <div id="new-terapia">
            <p>
                Nuova Terapia disponibile!!
            </p>
        </div>
    @endif

    @if( $numeroMessaggiNonLetti > 0 )
        <div id = "new-msg">
            @if( $numeroMessaggiNonLetti == 1)
                <p>
                    Hai {{$numeroMessaggiNonLetti}} nuovo messaggio ricevuto !!
                </p>
            @else
                <p>
                    Hai {{$numeroMessaggiNonLetti}} nuovi messaggi ricevuti !!
                </p>
            @endif
        </div>
    @endif
</div>
<div>
    <h1>Benvenuto {{ Auth::user()->name }} {{ Auth::user()->surname }}</h1>
    <h2>Accesso effettuato come paziente.</h2>
</div>
<div id="static-benv-container">
    <div class="static-benv-cell"><p>Benvenuto nella tua area riservata, dove la tua salute è la nostra priorità. Qui puoi accedere in modo sicuro e protetto a tutte le informazioni riguardanti il tuo percorso di cura. Il nostro obiettivo è offrirti un servizio personalizzato e efficiente, supportandoti in ogni fase del tuo trattamento.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/paziente/benvPaz_img1.png') }}" alt="benvPaz-img1"></div>
    <div class="static-benv-cell"><img src="{{ asset('images/paziente/benvPaz_img2.png') }}" alt="benvPaz-img2"></div>  
    <div class="static-benv-cell"><p>Nella sezione "I tuoi dati", troverai tutte le informazioni personali che hai fornito e che ci aiutano a garantirti un'assistenza mirata e precisa. La "Cartella clinica" ti permette di consultare rapidamente la tua storia medica, con report dettagliati e aggiornamenti in tempo reale sul tuo stato di salute.</p></div>
    <div class="static-benv-cell"><p>Attraverso "Eventi disturbi", puoi monitorare e segnalare eventuali sintomi o problematiche, consentendoci di intervenire prontamente. La sezione "Messaggi" è il tuo canale diretto di comunicazione con i nostri specialisti, sempre pronti a rispondere alle tue domande e a fornirti il supporto necessario.</p></div>
    <div class="static-benv-cell"><img src="{{ asset('images/paziente/benvPaz_img3.png') }}" alt="benvPaz-img3"></div>
</div>
@endsection