@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Załączniki do projektu: {{ $project->name }}</h2>

        <a href="{{ route('projects.index') }}" class="btn btn-secondary mb-3">← Powrót do projektów</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif



        {{-- Lista załączników --}}
        @if($attachments->isEmpty())
            <div class="alert alert-info">Brak załączników.</div>
        @else
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Nazwa pliku</th>
                    <th>Podgląd</th>
                    <th>Data</th>
                    <th>Usuń</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($attachments as $attachment)
                    <tr>
                        <td>{{ $attachment->file_name }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="btn btn-sm btn-info">Pobierz</a>
                        </td>
                        <td>{{ $attachment->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" onsubmit="return confirm('Na pewno usunąć?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Usuń</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        {{-- Formularz dodawania załączników --}}
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('attachments.store', $project) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="attachments" class="form-label">Dodaj załączniki</label>
                        <input type="file" name="attachments[]" multiple class="form-control" required
                               accept=".docx,.pdf,.xls,.png,.jpg,.jpeg,.webp">

                        <div class="form-text">Obsługiwane formaty: .docx, .pdf, .xls, .png, .jpg, .jpeg, .webp</div>

                    </div>
                    <button type="submit" class="btn btn-primary">Dodaj</button>
                </form>
            </div>
        </div>
    </div>
@endsection
