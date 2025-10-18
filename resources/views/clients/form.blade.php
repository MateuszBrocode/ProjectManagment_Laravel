<div class="mb-3">
    <label class="form-label">Nazwa</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $client->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Telefon</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">NIP</label>
    <input type="text" name="nip" class="form-control" value="{{ old('nip', $client->nip ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">REGON</label>
    <input type="text" name="regon" class="form-control" value="{{ old('regon', $client->regon ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Osoba kontaktowa</label>
    <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $client->contact_person ?? '') }}">
</div>

<button type="submit" class="btn btn-success">Zapisz</button>
