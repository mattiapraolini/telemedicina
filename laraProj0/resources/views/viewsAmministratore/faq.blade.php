@extends('layouts.amministratore')

@section('title', 'FAQ')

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
        <li>FAQ</li>
    </ul>
    <h1>Amministratore - FAQ</h1>
    <div class="static-user-container">
    @isset($faqs)
    {{ html()->form('GET')->route('amm_nuovoFAQ')->open() }}
        @foreach ($faqs as $faq)
        <div class="faq">
            <p class="domanda"> <b>DOMANDA: {{ $faq->domanda }}</b> {{ html()->checkbox('sel-faq[]')->value($faq->id) }}</p> 
            <p  class="risposta"> <b>RISPOSTA: </b> {{ $faq->risposta }}</p>
        </div>
        @endforeach

        <!--Paginazione-->
        @include('pagination.paginator', ['paginator' => $faqs])

        <input type="submit" value="Aggiungi una FAQ"></input>
        <input type="submit" formaction="{{ route('amm_modificaFAQ') }}" value="Modifica la FAQ selezionata" class="edit-submit" disabled></input>
        <input type="submit" formaction="{{ route('amm_confEliminaFAQ') }}" value="Elimina le FAQ selezionate" id="delete-submit" disabled></input>
    {{ html()->form()->close() }}
    @endisset()
    </div>
</div>
@endsection