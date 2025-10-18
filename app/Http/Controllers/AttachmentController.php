<?php

    namespace App\Http\Controllers;

    use App\Models\Attachment;
    use App\Models\Project;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;

    class AttachmentController extends Controller
    {
        public function store(Request $request, Project $project)
        {
            $request->validate([
                'attachments.*' => 'required|file|mimes:docx,pdf,xls,png,jpg,jpeg,webp|max:10240',
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('attachments', 'public');

                    $project->attachments()->create([
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            return redirect()->route('projects.attachments', $project)->with('success', 'Załączniki dodane.');
        }

        public function destroy(Attachment $attachment)
        {
            Storage::disk('public')->delete($attachment->file_path);
            $attachment->delete();

            return back()->with('success', 'Załącznik usunięty.');
        }
    }

