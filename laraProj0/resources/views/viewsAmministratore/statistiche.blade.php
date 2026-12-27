@extends('layouts.amministratore')

@section('title', 'Statistiche')

@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    showStatsDisturbi()
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li>Statistiche</li>
    </ul>
    <h1>Amministratore - Statistiche</h1>
    <div class="static-user-container">
    <h2>Pazienti per clinico</h2>
    <p id="stats1">{{ $mediaPazientiPerClinici }}</p>

    <h2>Statistiche pazienti</h2>
    <table class="table">
        <tr>
            <th>CODICE</th><th>NOME</th><th>COGNOME</th><th>MEDIA DI EVENTI PER DISTURBO</th><th>NUMERO DI CAMBI DI TERAPIA</th>
        </tr>
        @foreach($stats_pazienti as $paziente)
        <tr>
            <td>{{$paziente->cod_paziente}}</td><td>{{$paziente->name}}</td><td>{{$paziente->surname}}</td><td>{{$paziente->media_eventi_per_disturbo}}</td><td>{{$paziente->num_cambi_terapia}}</td>
        </tr>
        @endforeach
    </table>

    <h2>Statistiche disturbi</h2>
    <table class="table">
        <tr>
            <th>CODICE</th><th>NOME</th><th>DESCRIZIONE</th><th>NUMERO DI EVENTI PER IL DISTURBO</th>
        </tr>
        @foreach($stats_disturbi as $disturbo)
        <tr>
            <td>{{$disturbo->cod_disturbo_motorio}}</td><td>{{$disturbo->nome}}</td><td>{{$disturbo->descrizione}}</td><td class="valori" id="{{$disturbo->cod_disturbo_motorio}}"><i id="icona{{$disturbo->cod_disturbo_motorio}}" class="fa-solid fa-eye"></i><span class="dati" id="dato{{$disturbo->cod_disturbo_motorio}}" style = "display:none" >{{$disturbo->num_eventi}}</span></td>
        </tr>
        @endforeach
    </table>
    </div>
</div>
@endsection