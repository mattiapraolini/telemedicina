@extends('layouts.amministratore')

@section('title', 'Elimina Disturbi')

@section('content')
<div class="static">
<ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_disturbi') }}">Disturbi</a></li>
        <li>Elimina disturbi</li>
    </ul>
    <h1>Amministratore - Elimina Disturbi</h1>
    <div class="static-user-container">
        <p>Sei sicuro di voler eliminare i disturbi selezionati</p>
        @isset($disturbiDaEliminare)
        {{ html()->form('POST')->route('amm_eliminaDisturbi')->open() }}

            @foreach ($disturbiDaEliminare as $disturbo)
            <div class="disturbo">
                {{ html()->hidden('disturbiDaEliminare[]')->value($disturbo->cod_disturbo_motorio) }}
                <p> <b>{{ $disturbo->nome }}</b>: </p> 
                <p>{{ $disturbo->descrizione }}</p>
            </div>
            @endforeach

        <input type="submit" value="Elimina i disturbi elencati"></input>
        {{ html()->form()->close() }}

        {{ html()->form('GET')->route('amm_disturbi')->open() }}
        <input type="submit" value="Annulla l'eliminazione"></input>
        {{ html()->form()->close() }}
   
        @endisset()
    </div>
</div>
@endsection