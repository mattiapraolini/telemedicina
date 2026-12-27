@extends('layouts.paziente')

@section('title', 'Feedback')

@section('content')
<div class="static">
<div id="static-user-container">
    <p>{{ $message }}</p>
    <form action="{{ route('paziente') }}" method="GET">
        <div class="button">
        <input type="submit" value="Home Paziente">
        </div>
    </form>
    </div>
</div>
@endsection