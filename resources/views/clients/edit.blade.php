@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edytuj klienta</h2>
        <form action="{{ route('clients.update', $client) }}" method="POST">
            @csrf
            @method('PUT')
            @include('clients.form', ['client' => $client])
        </form>
    </div>
@endsection
