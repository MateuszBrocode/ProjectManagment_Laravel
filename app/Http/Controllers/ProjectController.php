<?php

    namespace App\Http\Controllers;

    use App\Models\Project;
    use App\Models\Client;
    use App\Models\Attachment;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Facades\Auth;


    class ProjectController extends Controller
    {
        public function index(Request $request)
        {
            $query = Project::with('client', 'attachments');

            if ($request->has('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            $projects = $query->paginate(5);
            return view('projects.index', compact('projects'));
        }

        public function create()
        {
            $clients = Client::all();
            return view('projects.create', compact('clients'));
        }

        public function store(Request $request)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'budget' => 'required|numeric|min:0',
                'client_id' => 'nullable|exists:clients,id',
                'time_estimate' => 'nullable|numeric|min:0',
                'time_logged' => 'nullable|numeric|min:0',
                'attachments.*' => 'nullable|file|mimes:docx,pdf,xls,png,jpg,jpeg,webp|max:10240',
            ]);

            $validated['user_id'] = Auth::id();

            $project = Project::create($validated);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    $project->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return redirect()->route('projects.index')->with('success', 'Projekt został utworzony.');
        }

        public function edit(Project $project)
        {
            $clients = Client::all();
            return view('projects.edit', compact('project', 'clients'));
        }

        public function update(Request $request, Project $project)
        {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'budget' => 'required|numeric|min:0',
                'client_id' => 'nullable|exists:clients,id',
                'time_estimate' => 'nullable|numeric|min:0',
                'time_logged' => 'nullable|numeric|min:0',
                'attachments.*' => 'nullable|file|mimes:docx,pdf,xls,png,jpg,jpeg,webp|max:10240',
            ]);

            $project->update($validated);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    $project->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return redirect()->route('projects.index')->with('success', 'Projekt został zaktualizowany.');
        }

        public function destroy(Project $project)
        {
            foreach ($project->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->file_path);
                $attachment->delete();
            }

            $project->delete();
            return redirect()->route('projects.index')->with('success', 'Projekt został usunięty.');
        }

        public function attachments(Project $project)
        {
            $attachments = $project->attachments;
            return view('projects.attachments', compact('project', 'attachments'));
        }
    }
