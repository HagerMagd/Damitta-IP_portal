<?php

namespace App\Http\Controllers\Dashboard\Executive;

use App\Http\Controllers\Controller;
use App\Models\committee;
use App\Models\researche;
use App\Models\ResearchFile;
use App\Models\ExecutiveReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ExecutiveConttoller extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,under_review,revision_required,committee_review,approved,rejected',
        ]);

        $search = $request->search;
        $status = $request->status;

        $totalResearches = researche::count();
        $pendingResearches = researche::where('status', 'pending')->count();
        $underReviewResearches = researche::where('status', 'under_review')->count();
        $approvedResearches = researche::where('status', 'approved')->count();
        $rejectedResearches = researche::where('status', 'rejected')->count();

        $researches = researche::with([
            'user',
            'committee',
            'researchesfiles'
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%$search%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%$search%")
                                ->orWhere('email', 'like', "%$search%");
                        });
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.executive.index', compact(
            'researches',
            'totalResearches',
            'pendingResearches',
            'underReviewResearches',
            'approvedResearches',
            'rejectedResearches',
            'search',
            'status'
        ));
    }

    public function show($id)
    {
        $research = researche::with([
            'user',
            'committee',
            'researchesfiles',
            'specialization'
        ])->findOrFail($id);

        // Find the suggested intellectual committee
        $suggestedCommittee = null;

        if ($research->specialization_id) {
            $suggestedCommittee = committee::where('type', 'intellectual')
                ->where('specialization_id', $research->specialization_id)
                ->first();
        }

        // Get all intellectual committees
        $committees = committee::where('type', 'intellectual')
            ->orderBy('name')
            ->get();

        return view(
            'dashboard.executive.research-details',
            compact('research', 'suggestedCommittee', 'committees')
        );
    }



    public function acceptResearch(Request $request, $id)
    {
        // Validate the selected committee
        $validated = $request->validate([
            'committee_id' => ['required', 'exists:committees,id'],
        ]);

        // Make sure the selected committee is an intellectual committee
        $selectedCommittee = committee::where('id', $validated['committee_id'])
            ->where('type', 'intellectual')
            ->first();

        if (!$selectedCommittee) {
            return back()
                ->withErrors(['committee_id' => 'Please select a valid intellectual committee.'])
                ->withInput();
        }

        DB::transaction(function () use ($id, $selectedCommittee) {

            $research = researche::lockForUpdate()->findOrFail($id);

            // Only pending researches can be accepted by the executive office
            if ($research->status !== 'pending') {
                abort(422, 'This research cannot be accepted in its current status.');
            }

            // Save the selected committee and forward the research
            $research->update([
                'committee_id' => $selectedCommittee->id,
                'status' => 'under_review',
            ]);

            // Record the executive approval
            ExecutiveReview::create([
                'research_id' => $research->id,
                'executive_id' => auth()->id(),
                'action' => 'accepted',
                'notes' => null,
            ]);
        });

        return redirect()
            ->route('executive.index')
            ->with('success', 'Research accepted and forwarded to the selected committee successfully.');
    }


    public function requestRevision(Request $request, $id)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($id, $validated) {

            $research = researche::lockForUpdate()->findOrFail($id);

            if (!in_array($research->status, ['pending', 'under_review'])) {
                abort(422, 'This research cannot be reviewed in its current status.');
            }

            ExecutiveReview::create([
                'research_id' => $research->id,
                'executive_id' => auth()->id(),
                'action' => 'revision_requested',
                'notes' => $validated['notes'],
            ]);

            $research->update([
                'status' => 'revision_required',
            ]);
        });

        return redirect()
            ->route('executive.index')
            ->with('success', 'Revision requested successfully.');
    }

    public function preview($researchId, $fileId)
    {
        $research = researche::findOrFail($researchId);

        $file = ResearchFile::where('research_id', $research->id)
            ->findOrFail($fileId);

        if (!Storage::disk('local')->exists($file->file_path)) {
            abort(404, 'File not found.');
        }

        $extension = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));

        // Word files: download
        if (in_array($extension, ['doc', 'docx'])) {
            return Storage::disk('local')->download($file->file_path, $file->file_name);
        }

        $mimeTypes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
        ];

        if (!isset($mimeTypes[$extension])) {
            abort(415, 'This file type is not supported.');
        }

        return response()->file(
            Storage::disk('local')->path($file->file_path),
            [
                'Content-Type'           => $mimeTypes[$extension],
                'Content-Disposition'    => 'inline; filename="' . basename($file->file_name) . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
