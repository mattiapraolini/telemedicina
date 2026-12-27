@extends('layouts.amministratore')

@section('title', 'Elimina Strumenti Terapeutici')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_strumenti') }}">Strumenti terapeutici</a></li>
        <li>Elimina strumenti terapeutici</li>
    </ul>
    <h1>Amministratore - Elimina Strumenti Terapeutici</h1>
    <div class="static-user-container">
    <p>Sei sicuro di voler eliminare gli strumenti terapeutici selezionati</p>
    @isset($strumentiDaEliminare)
    {{ html()->form('POST')->route('amm_eliminaStrumenti')->open() }}
        <table class="table">
            <tr>
                <th>NOME</th><th>TIPO</th><th>DESCRIZIONE</th>
            </tr>
            @foreach ($strumentiDaEliminare as $strumento)
            <tr class="strumento">
            {{ html()->hidden('strumentiDaEliminare[]')->value($strumento->cod_strumento) }}
                <td> {{ $strumento->nome }} </td><td> {{ $strumento->tipo }} </td><td> {{ $strumento->descrizione }} </td>
            </tr>
            @endforeach
        </table>
        <input type="submit" value="Elimina gli strumenti terapeutici elencati"></input>
    {{ html()->form()->close() }}

    {{ html()->form('GET')->route('amm_strumenti')->open() }}
        <input type="submit" value="Annulla l'eliminazione"></input>
    {{ html()->form()->close() }}
    
    @endisset()
    </div>
</div>
@endsection