@extends('layouts.clinico')

@section('title', 'Messaggi')


@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    disableMessageButtonsWithRadio();
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_messaggi') }}">Messaggi</a></li>
        <li>Messaggi Inviati</li>
    </ul>
    <h1>Clinico - Messaggi Inviati</h1>
    <div class="static-user-container">
    {{ html()->form('GET')->route('clin_visualizzaMessaggio')->class(['view-messaggi-ricevuti'])->open() }}
    @csrf
    @if($messaggiInviati->isEmpty())
        <p> Non ci sono messaggi inviati </p>
    @else
        <div class="view-messaggi">
            <table class="table">
                <tr>
                    <th>DESTINATARIO</th><th>OGGETTO</th><th>ORARIO</th>
                </tr>
                @foreach($messaggiInviati as $messaggio)
                <tr>
                    <td>{{ $messaggio->username }}</td>
                    <td>{{ $messaggio->oggetto }}</td>
                    <td>{{ $messaggio->orario }}</td>
                    <td><input type="radio" name="messaggio" value="{{ $messaggio->cod_messaggio }}"></td>
                </tr>
                @endforeach
            </table>
            @include('pagination.paginator', ['paginator' => $messaggiInviati])

            {{ html()->hidden('canAnswer')->value(0) }}
            <input type="submit" value="Visualizza Messaggio" id="visualizzaMessaggio-btn" disabled></input>
            {{html()->form()->close()}}
        </div>
    @endif
</div>
@endsection