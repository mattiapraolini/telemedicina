@extends('layouts.public')

@section('title', 'Home')

@section('content')
<div id="static-container">
    <div class="static-image">
        <img src="{{ asset('images/home/telemedicina_homepage.jpg') }}" alt="telemedicina-home" class="img-resolution">
    </div>
    <div class="static-descrizione">
        <h1>Telemedicina</h1>
        <p>La nostra missione &egrave; rendere l'accesso all'assistenza medica pi&ugrave; conveniente, rapido ed efficiente. Con la nostra piattaforma di telemedicina, puoi consultare i clinici e ricevere cure di alta qualit&agrave; senza dover lasciare la comodit&agrave; della tua casa.</p>
        <br><p><a href="{{ asset('pdf/DocumentazioneProgettoTWeb.pdf') }}">La documentazione del progetto è a questo link</a></p>
    </div>
</div>
@endsection