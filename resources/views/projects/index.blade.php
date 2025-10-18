@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-kanban-fill"></i> Lista projektów</h2>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Nowy projekt
        </a>
    </div>

    <form method="GET" action="{{ route('projects.index') }}" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Szukaj po nazwie projektu...">
            <button class="btn btn-outline-secondary" type="submit">Szukaj</button>
        </div>
    </form>

    @if($projects->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th>Nazwa</th>
                    <th>Budżet</th>
                    <th>Klient</th>
                    <th>Estymacja</th>
                    <th>Zarejestrowany czas</th>
                    <th>Załączniki</th>
                    <th>Akcje</th>
                </tr>
                </thead>
                <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>
                        <td>{{ number_format($project->budget, 2) }} zł</td>
                        <td>{{ $project->client->name ?? 'Brak' }}</td>
                        <td>
                            {{ $project->time_estimate > 0 ? number_format($project->time_estimate, 1) . ' h' : 'Brak' }}
                        </td>

                        <td>
                            {{ $project->time_logged > 0 ? number_format($project->time_logged, 1) . ' h' : 'Brak' }}
                        </td>

                        <td>
                            @if($project->attachments->count())
                                <a href="{{ route('projects.attachments', $project) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-paperclip"></i> ({{ $project->attachments->count() }})
                                </a>
                            @else
                                <span class="text-muted">Brak</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Na pewno usunąć projekt?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginacja -->
        <div class="d-flex justify-content-center mt-4">
            {{ $projects->links() }}
        </div>
    @else
        <div class="alert alert-info">Brak projektów do wyświetlenia.</div>
    @endif
@endsection
