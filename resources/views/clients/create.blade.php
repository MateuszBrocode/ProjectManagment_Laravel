@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Dodaj klienta</h2>
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            @include('clients.form')
        </form>
    </div>
@endsection
