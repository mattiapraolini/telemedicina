@extends('layouts.amministratore')

@section('title', 'Feedback')

@section('content')
<div class="static">
    <div class="static-user-container">
        <p>{{ $message }}</p>
        <form action="{{ route('amministratore') }}" method="GET">
                <input type="submit" value="Home Amministratore">
        </form>
    </div>
</div>
@endsection