<?php

    namespace App\Http\Controllers;

    use App\Models\Client;
    use Illuminate\Http\Request;

    class ClientController extends Controller
    {
        public function index()
        {
            $clients = Client::paginate(10);
            return view('clients.index', compact('clients'));
        }

        public function create()
        {
            return view('clients.create');
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:30',
                'nip' => 'nullable|string|max:20',
                'regon' => 'nullable|string|max:20',
                'contact_person' => 'nullable|string|max:255',
            ]);

            Client::create($validated);
            return redirect()->route('clients.index')->with('success', 'Klient dodany.');
        }

        public function edit(Client $client)
        {
            return view('clients.edit', compact('client'));
        }

        public function update(Request $request, Client $client)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:30',
                'nip' => 'nullable|string|max:20',
                'regon' => 'nullable|string|max:20',
                'contact_person' => 'nullable|string|max:255',
            ]);

            $client->update($validated);
            return redirect()->route('clients.index')->with('success', 'Dane klienta zaktualizowane.');
        }

        public function destroy(Client $client)
        {
            $client->delete();
            return redirect()->route('clients.index')->with('success', 'Klient usunięty.');
        }
    }
