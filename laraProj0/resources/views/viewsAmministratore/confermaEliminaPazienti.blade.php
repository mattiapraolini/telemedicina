@extends('layouts.amministratore')

@section('title', 'Elimina Pazienti')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_pazienti') }}">Pazienti</a></li>
        <li>Elimina Pazienti</li>
    </ul>
    <h1>Amministratore - Elimina Pazienti</h1>
    <div class="static-user-container">
        <p>Sei sicuro di voler eliminare i pazienti selezionati?</p>
        @isset($pazientiDaEliminare)
        {{ html()->form('POST')->route('amm_eliminaPazienti')->open() }}
            <table class="table">
                <tr>
                    <th>NOMINATIVO</th><th>USERNAME</th><th>SESSO</th><th>DATA DI NASCITA</th><th>INDIRIZZO</th><th>EMAIL</th><th>TELEFONO</th>
                </tr>
                @foreach ($pazientiDaEliminare as $paziente)
                <tr class="paziente">
                    {{ html()->hidden('pazientiDaEliminare[]')->value($paziente->id_utente) }}
                    <td> {{ $paziente->name }} {{ $paziente->surname }} </td><td> {{ $paziente->username }} </td><td> {{ $paziente->genere }} </td><td> {{ $paziente->data_di_nascita }} </td><td> {{ $paziente->indirizzo }} </td><td> {{ $paziente->email }} </td><td> {{ $paziente->telefono }} </td>
                </tr>
                @endforeach
            </table>
        <input type="submit" value="Elimina i pazienti elencati"></input>
        {{ html()->form()->close() }}

        {{ html()->form('GET')->route('amm_pazienti')->class(['formOtherAction'])->open() }}
        <input type="submit" value="Annulla l'eliminazione"></input>
        {{ html()->form()->close() }}
        @endisset()
    </div>
</div>
@endsection