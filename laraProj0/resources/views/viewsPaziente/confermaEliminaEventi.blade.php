@extends('layouts.paziente')

@section('title', 'Cancella Disturbi')


@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li><a href="{{ route('paz_eventi') }}">Eventi disturbo</a></li>
        <li>Cancella Eventi Disturbo</li>
    </ul>
    <h1>Paziente - Cancella eventi</h1>
    <div class="static-user-container">
    <p>Sei sicuro di voler eliminare i pazienti selezionati</p>
    @isset($eventiDaEliminare)
    {{ html()->form('POST')->route('paz_eliminaEventi')->open() }}
        <table class="table">
            <tr>
                <th>NOME</th><th>ORARIO</th><th>DURATA</th><th>INTENSIT&Agrave;</th>
            </tr>
            @foreach ($eventiDaEliminare as $eventi)
            <tr class="disturbo">
                {{ html()->hidden('eventiDaEliminare[]')->value($eventi->cod_evento) }}
                <td> {{ $eventi->nome }} </td><td> {{ $eventi->orario }} </td><td> {{ $eventi->durata }} </td><td> {{ $eventi->intensita }} </td>
            </tr>
            @endforeach
        </table>
    
        <input type="submit"  value="Elimina gli eventi elencati"></input>
    {{ html()->form()->close() }}
    
    {{ html()->form('GET')->route('paz_eventi')->open() }}
    <input type="submit" value="Annulla l'eliminazione"></input>
    {{ html()->form()->close() }}
  @endisset()
  </div>
</div>
@endsection