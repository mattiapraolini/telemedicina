@extends('layouts.amministratore')

@section('title', 'Clinici')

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
        <li>Clinici</li>
    </ul>
    <h1>Amministratore - Clinici</h1>
    <div class="static-user-container">
    @isset($clinici)
    {{ html()->form('GET')->route('amm_nuovoClinico')->open() }}
        <table class="table">
            <tr>
                <th>NOMINATIVO</th><th>USERNAME</th><th>RUOLO</th><th>SPECIALIZZAZIONE</th><th>EMAIL</th>
            </tr>
            @foreach ($clinici as $clinico)
            <tr class="clinico">
                <td> {{ $clinico->name }} {{ $clinico->surname }} </td><td> {{ $clinico->username }} </td><td> {{ $clinico->ruolo }} </td><td> {{ $clinico->specializzazione }} </td><td> {{ $clinico->email }} </td>
                <td>{{ html()->checkbox('sel-clinici[]')->value($clinico->id_utente) }}</td>
            </tr>
            @endforeach
        </table>
    <!--Paginazione-->
    @include('pagination.paginator', ['paginator' => $clinici])

    <input type="submit" value="Aggiungi un Clinico"></input>
    <input type="submit" formaction="{{ route('amm_modificaClinico') }}" value="Modifica il clinico selezionato" class="edit-submit" disabled></input>
    <input type="submit" formaction="{{ route('amm_confEliminaClinici') }}" value="Elimina i clinici selezionati" id="delete-submit" disabled></input>
    
    {{ html()->form()->close() }}
    @endisset()
    </div>
</div>
@endsection 