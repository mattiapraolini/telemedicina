@extends('layouts.amministratore')

@section('title', 'Disturbi')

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
        <li>Disturbi</li>
    </ul>
    <h1>Amministratore - Disturbi</h1>
    <div class="static-user-container">
    @isset($disturbi)
    {{ html()->form('GET')->route('amm_nuovoDisturbo')->open() }}
        @foreach ($disturbi as $disturbo)
        <div class="disturbi">
            <p class="disturbo"> <b>{{ $disturbo->nome }}</b>:   &nbsp &nbsp {{ html()->checkbox('sel-disturbi[]')->value($disturbo->cod_disturbo_motorio) }}</p> 
            <p class="descrizione-disturbo">{{ $disturbo->descrizione }}</p>
        </div>
        @endforeach

        <!--Paginazione-->
        @include('pagination.paginator', ['paginator' => $disturbi])

        <input type="submit" value="Aggiungi un disturbo"></input>
        <input type="submit" formaction="{{ route('amm_modificaDisturbo') }}" value="Modifica il disturbo selezionato" class="edit-submit" disabled></input>
        <input type="submit" formaction="{{ route('amm_confEliminaDisturbi') }}" value="Elimina i disturbo selezionati" id="delete-submit" disabled></input>
    {{ html()->form()->close() }}
    @endisset()
    </div>
</div>
@endsection