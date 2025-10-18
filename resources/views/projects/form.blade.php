<div class="mb-3">
    <label class="form-label">Nazwa projektu</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Budżet (zł)</label>
    <input type="number" name="budget" class="form-control" step="0.01" value="{{ old('budget', $project->budget ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Klient</label>
    <select name="client_id" class="form-select">
        <option value="">-- Wybierz klienta --</option>
        @foreach($clients as $client)
            <option value="{{ $client->id }}" {{ (old('client_id', $project->client_id ?? '') == $client->id) ? 'selected' : '' }}>
                {{ $client->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="time_estimate">Estymowany czas</label>
    <input type="number" step="0.1" name="time_estimate" class="form-control"
           value="{{ old('time_estimate') }}">
</div>

<div class="mb-3">
    <label for="time_logged">Zarejestrowany czas</label>
    <input type="number" step="0.1" name="time_logged" class="form-control"
           value="{{ old('time_logged', 0) }}">
</div>


<div class="mb-3">
    <label class="form-label">Załączniki</label>
    <input type="file" name="attachments[]" multiple class="form-control" required
           accept=".docx,.pdf,.xls,.png,.jpg,.jpeg,.webp">

    <div class="form-text">Obsługiwane formaty: .docx, .pdf, .xls, .png, .jpg, .jpeg, .webp</div>
</div>

<button class="btn btn-success" type="submit">
    <i class="bi bi-save"></i> Zapisz
</button>
