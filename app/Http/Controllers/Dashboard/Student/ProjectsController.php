<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\dashboard\student\StoreProjectRequest;
use App\Models\researche;
use App\Models\ResearchFile;
use App\Notifications\ProjectSubmittedNotification;
use App\Utlis\FileManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\specialization;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Notifications\ResearchResubmittedNotification;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.student.projects');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()

    {
        $specializations = specialization::orderBy('name')->get();
        return view('dashboard.student.submit_projects', compact('specializations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        if (auth()->user()->status == 'false') {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Your account is restricted from submitting new research.'
                );
        }

        DB::beginTransaction();
        try {
            $research = researche::create([
                'title' => $request->title,
                'desc' => $request->desc,
                'status' => 'pending',
                'specialization_id' => $request->specialization_id,
                'user_id' => auth()->user()->id,
                'hash' => hash('sha256', uniqid()),
            ]);
            $mainResearch = FileManager::upload($request->file('main_research'), 'researches');

            $registrationForm = FileManager::upload(
                $request->file('registration_form'),
                'researches'
            );

            ResearchFile::create([
                'research_id' => $research->id,
                'file_name' => basename($mainResearch),
                'file_path' => $mainResearch,
                'category' => 'main_research',
            ]);
            ResearchFile::create([
                'research_id' => $research->id,
                'file_name' => basename($registrationForm),
                'file_path' => $registrationForm,
                'category' => 'registration_form',
            ]);
            if ($request->hasFile('ethics_document')) {

                $path = FileManager::upload(
                    $request->file('ethics_document'),
                    'researches'
                );

                ResearchFile::create([
                    'research_id' => $research->id,
                    'file_name' => basename($path),
                    'file_path' => $path,
                    'category' => 'ethics_document',
                ]);
            }
            if ($request->hasFile('supporting_documents')) {
                foreach ($request->file('supporting_documents') as $file) {

                    $path = FileManager::upload($file, 'researches');
                    ResearchFile::create([
                        'research_id' => $research->id,
                        'file_name' => basename($path),
                        'file_path' => $path,
                        'category' => 'supporting_document',
                    ]);
                }
            }

            DB::commit();
            auth()->user()->notify(
                new ProjectSubmittedNotification($research)
            );
            return redirect()->back()->with('success', 'Your Project Uploaded Successeflly!');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $research = researche::where('id', $id)
            ->where('user_id', auth()->id())
            ->with([
                'researchesfiles',
                'specialization',
                'committee',
                'executive_reviews' => function ($query) {
                    $query->latest();
                },
            ])
            ->firstOrFail();

        return view('dashboard.student.show_project', compact('research'));
    }

    /**
     * Download a research file.
     */
    public function downloadFile(string $id, string $fileId)
    {
        // Make sure the research belongs to the logged-in student
        $research = researche::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Get the requested file from this research only
        $file = ResearchFile::where('id', $fileId)
            ->where('research_id', $research->id)
            ->firstOrFail();

        // Check that the physical file exists
        if (!Storage::disk('local')->exists($file->file_path)) {
            abort(404, 'The requested file does not exist.');
        }

        return Storage::disk('local')->download(
            $file->file_path,
            $file->file_name
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Get the research that belongs to the logged-in student
        $research = researche::where('id', $id)
            ->where('user_id', auth()->id())
            ->with([
                'researchesfiles',
                'specialization',
            ])
            ->firstOrFail();

        // Allow editing only when revision is required
        if ($research->status !== 'revision_required') {
            abort(403, 'You are not allowed to edit this research.');
        }

        // Get the latest revision request from the Executive Office
        $revisionRequest = $research->executive_reviews()
            ->where('action', 'revision_requested')
            ->latest()
            ->first();

        // Get specializations for the edit form
        $specializations = specialization::orderBy('name')->get();

        return view('dashboard.student.edit_project', compact(
            'research',
            'revisionRequest',
            'specializations'
        ));
    }

    
public function update(Request $request, string $id)
{
    $research = researche::where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    if ($research->status !== 'revision_required') {
        abort(403, 'You are not allowed to update this research.');
    }

    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],
        'desc' => ['required', 'string'],
        'specialization_id' => ['required', 'exists:specializations,id'],

        'main_research' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        'registration_form' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        'ethics_document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],

        'supporting_documents' => ['nullable', 'array'],
        'supporting_documents.*' => [
            'file',
            'mimes:pdf,doc,docx,jpg,jpeg,png',
            'max:10240',
        ],
    ]);

    DB::beginTransaction();

    try {

        $research->update([
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'specialization_id' => $validated['specialization_id'],
            'status' => 'pending',
        ]);

        if ($request->hasFile('main_research')) {

            $filePath = FileManager::upload(
                $request->file('main_research'),
                'researches'
            );

            ResearchFile::create([
                'research_id' => $research->id,
                'file_name' => basename($filePath),
                'file_path' => $filePath,
                'category' => 'main_research',
            ]);
        }

        if ($request->hasFile('registration_form')) {

            $filePath = FileManager::upload(
                $request->file('registration_form'),
                'researches'
            );

            ResearchFile::create([
                'research_id' => $research->id,
                'file_name' => basename($filePath),
                'file_path' => $filePath,
                'category' => 'registration_form',
            ]);
        }

        if ($request->hasFile('ethics_document')) {

            $filePath = FileManager::upload(
                $request->file('ethics_document'),
                'researches'
            );

            ResearchFile::create([
                'research_id' => $research->id,
                'file_name' => basename($filePath),
                'file_path' => $filePath,
                'category' => 'ethics_document',
            ]);
        }

        if ($request->hasFile('supporting_documents')) {

            foreach ($request->file('supporting_documents') as $file) {

                $filePath = FileManager::upload(
                    $file,
                    'researches'
                );

                ResearchFile::create([
                    'research_id' => $research->id,
                    'file_name' => basename($filePath),
                    'file_path' => $filePath,
                    'category' => 'supporting_document',
                ]);
            }
        }

        DB::commit();

    } catch (\Throwable $th) {

        DB::rollBack();

        throw $th;
    }

    // Notify all Executive Office users
    $executives = User::where('role', 'executive')->get();

    foreach ($executives as $executive) {
        $executive->notify(
            new ResearchResubmittedNotification($research)
        );
    }

    return redirect()
        ->route('student.dashboard.projects.index')
        ->with('success', 'Your updated research has been submitted successfully.');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
