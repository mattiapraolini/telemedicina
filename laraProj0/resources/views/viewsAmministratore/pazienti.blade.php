@extends('layouts.amministratore')

@section('title', 'Pazienti')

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
        <li>Pazienti</li>
    </ul>
    <h1>Amministratore - Pazienti</h1>
    <div class="static-user-container">
    @isset($pazienti)
    {{ html()->form('GET')->route('amm_confEliminaPazienti')->open() }}
        <table class="table">
            <tr>
                <th>NOMINATIVO</th><th>USERNAME</th><th>SESSO</th><th>DATA DI NASCITA</th><th>INDIRIZZO</th><th>EMAIL</th><th>TELEFONO</th>
            </tr>
            @foreach ($pazienti as $paziente)
            <tr class="paziente">
                <td> {{ $paziente->name }} {{ $paziente->surname }} </td><td> {{ $paziente->username }} </td><td> {{ $paziente->genere }} </td><td> {{ $paziente->data_di_nascita }} </td><td> {{ $paziente->indirizzo }} </td><td> {{ $paziente->email }} </td><td> {{ $paziente->telefono }} </td> 
                <td>{{ html()->checkbox('sel-patients[]')->value($paziente->id_utente) }}</td>
            </tr>
            @endforeach
        </table>
    <!--Paginazione-->
    @include('pagination.paginator', ['paginator' => $pazienti])
    <input type="submit" value="Elimina i pazienti selezionati" id="delete-submit" disabled></input>
    {{ html()->form()->close() }}
    @endisset()
</div>
</div>
@endsection
