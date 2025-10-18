@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edytuj projekt</h2>

        <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('projects.form', ['project' => $project])
        </form>
    </div>
@endsection
