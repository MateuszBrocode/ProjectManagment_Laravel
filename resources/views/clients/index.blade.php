@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Lista klientów</h2>
        <a href="{{ route('clients.create') }}" class="btn btn-primary mb-3">Dodaj klienta</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Nazwa</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>NIP</th>
                <th>REGON</th>
                <th>Osoba kontaktowa</th>
                <th>Akcje</th>
            </tr>
            </thead>
            <tbody>
            @foreach($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->nip }}</td>
                    <td>{{ $client->regon }}</td>
                    <td>{{ $client->contact_person }}</td>
                    <td>
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning">Edytuj</a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Na pewno?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Usuń</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $clients->links() }}
    </div>
@endsection
