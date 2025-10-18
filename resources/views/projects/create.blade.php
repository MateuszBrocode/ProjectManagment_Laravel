@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Dodaj nowy projekt</h2>

        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('projects.form', ['project' => null])
        </form>
    </div>
@endsection
