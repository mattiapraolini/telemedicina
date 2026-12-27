@extends('layouts.amministratore')

@section('title', 'Elimina Clinici')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_clinici') }}">Clinici</a></li>
        <li>Elimina clinico</li>
    </ul>
    <h1>Amministratore - Elimina Clinici</h1>
    <div class="static-user-container">
        <p>Sei sicuro di voler eliminare i pazienti selezionati</p>
        @isset($cliniciDaEliminare)
        {{ html()->form('POST')->route('amm_eliminaClinici')->open() }}
            <table class="table">
                <tr>
                    <th>NOMINATIVO</th><th>USERNAME</th><th>RUOLO</th><th>SPECIALIZZAZIONE</th><th>EMAIL</th>
                </tr>
                @foreach ($cliniciDaEliminare as $clinico)
                <tr class="clinico">
                    {{ html()->hidden('cliniciDaEliminare[]')->value($clinico->id_utente) }}
                    <td> {{ $clinico->name }} {{ $clinico->surname }} </td><td> {{ $clinico->username }} </td><td> {{ $clinico->ruolo }} </td><td> {{ $clinico->specializzazione }} </td><td> {{ $clinico->email }} </td>
                </tr>
                @endforeach
            </table>

        <input type="submit" value="Elimina i clinici elencati"></input>
        {{ html()->form()->close() }}

        {{ html()->form('GET')->route('amm_clinici')->open() }}
        <input type="submit" value="Annulla l'eliminazione"></input>
        {{ html()->form()->close() }}
    
        @endisset()
    </div>
</div>
@endsection 