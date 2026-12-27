@extends('layouts.amministratore')

@section('title', 'Strumenti Terapeutici')

@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    disableButtons();
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li>Strumenti Terapeutici</li>
    </ul>
    <h1>Amministratore - Strumenti Terapeutici</h1>
    <div class="static-user-container">
    @isset($strumenti)
    {{ html()->form('GET')->route('amm_nuovoStrumento')->open() }}
        <table class="table">
            <tr>
                <th>NOME</th><th>TIPO</th><th>DESCRIZIONE</th>
            </tr>
            @foreach ($strumenti as $strumento)
            <tr class="strumento">
                <td> {{ $strumento->nome }} </td><td> {{ $strumento->tipo }} </td><td> {{ $strumento->descrizione }} </td>
                <td>{{ html()->checkbox('sel-strumenti[]')->value($strumento->cod_strumento) }}</td> 
            </tr>
            @endforeach
        </table>
    <!--Paginazione-->
    @include('pagination.paginator', ['paginator' => $strumenti])
    <input type="submit" value="Aggiungi uno strumento terapeutico"></input>
    <input type="submit" formaction="{{ route('amm_modificaStrumento') }}" value="Modifica lo strumento terapeutico selezionato" class="edit-submit" disabled></input>
    <input type="submit" formaction="{{ route('amm_confEliminaStrumenti') }}" value="Elimina gli strumenti terapeutici selezionati" id="delete-submit" disabled></input>
    {{ html()->form()->close() }}
    @endisset()
    </div>
</div>
@endsection