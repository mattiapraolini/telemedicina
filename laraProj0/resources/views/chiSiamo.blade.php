@extends('layouts.public')

@section('title', 'Chi Siamo')

@section('content')
<div id="static-container">
    <div class="static-image">
        <img src="{{ asset('images/home/telemedicina_chisiamopage.jpg') }}" alt="telemedicina-chisiamo" class="img-resolution">
    </div>
    <div class="static-descrizione">
        <h1>CHI SIAMO:</h1>
        <p>Siamo un gruppo di clinici che si occupano di fornire servizi medici e riabilitativi in modo da rendere pi&ugrave; rapido ed efficace il contatto diretto con il nostro paziente, cercando di ridurre i tempi di attesa per l’assegnazione di terapie mediche o riabilitative.
        </p>
    </div>
</div>
@endsection