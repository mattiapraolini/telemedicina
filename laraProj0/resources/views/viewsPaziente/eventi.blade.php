@extends('layouts.paziente')

@section('title', 'Eventi Disturbi')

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
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li>Eventi disturbo</li>
    </ul>
    <h1>Paziente - Eventi disturbo</h1>
    <div class="static-user-container">
    <div class="view-data-disturbi">
        @isset($paziente_eventi_disturbo)
        <form action="{{ route('paz_aggiungiEvento') }}" id="form-disturbi" method="GET">
            @csrf
                <table class="table">
                    <tr>
                        <th>NOME DISTURBO</th><th>ORARIO</th><th>INTENSIT&Agrave;</th><th>DURATA</th>
                    </tr>
                    @foreach($paziente_eventi_disturbo as $eve_dis)
                    <tr>
                        <td>{{ $eve_dis->nome }}</td>
                        <td>{{ $eve_dis->orario }}</td>
                        <td>{{ $eve_dis->intensita }}</td>
                        <td>{{ $eve_dis->durata }}</td>
                        <td><input type="checkbox" value="{{ $eve_dis->cod_evento }}" name="check[]"></td>
                    </tr>
                    @endforeach
                </table>
                
            @include('pagination.paginator', ['paginator' => $paziente_eventi_disturbo])

            <input type="submit" id="aggiungi" value="Aggiungi evento">
            <input type="submit" id="delete-submit" formaction="{{ route('paz_confEliminaEventi') }}" value="Elimina" disabled></input>
        </form>
        </div>
    </div>
    @endisset()
</div>
@endsection