<?php

namespace App\Http\Controllers\Dashboard\Executive;

use App\Http\Controllers\Controller;
use App\Models\committee;
use App\Models\researche;
use App\Models\ResearchFile;
use App\Models\ExecutiveReview;
use App\Notifications\ResearchAcceptedNotification;
use App\Notifications\ResearchRevisionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ExecutiveConttoller extends Controller
{



    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:pending,revision_required',
        ]);

        $search = $request->search;
        $status = $request->status;

        // Count active requests only
        $totalResearches = researche::whereIn('status', [
            'pending',
            'revision_required',
        ])->count();

        $pendingResearches = researche::where('status', 'pending')->count();

        $revisionRequiredResearches = researche::where(
            'status',
            'revision_required'
        )->count();

        // Get active research requests
        $researches = researche::with([
            'user',
            'committee',
            'researchesfiles',
        ])
            ->whereIn('status', [
                'pending',
                'revision_required',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Notifications
        $unreadNotificationsCount = auth()->user()
            ->unreadNotifications()
            ->count();

        $notifications = auth()->user()
            ->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.executive.index', compact(
            'researches',
            'totalResearches',
            'pendingResearches',
            'revisionRequiredResearches',
            'search',
            'status',
            'unreadNotificationsCount',
            'notifications'
        ));
    }




    public function show($id)
    {
        $research = researche::with([
            'user',
            'committee',
            'researchesfiles',
            'specialization',

            // Load executive review history with executive user
            'executive_reviews' => function ($query) {
                $query->with('executive')->latest();
            },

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
        $validated = $request->validate([
            'committee_id' => ['required', 'exists:committees,id'],
        ]);

        $selectedCommittee = committee::where('id', $validated['committee_id'])
            ->where('type', 'intellectual')
            ->first();

        if (!$selectedCommittee) {
            return back()
                ->withErrors(['committee_id' => 'Please select a valid intellectual committee.'])
                ->withInput();
        }

        $research = DB::transaction(function () use ($id, $selectedCommittee) {

            $research = researche::lockForUpdate()->findOrFail($id);

            if ($research->status !== 'pending') {
                abort(422, 'This research cannot be accepted in its current status.');
            }

            $research->update([
                'committee_id' => $selectedCommittee->id,
                'status' => 'under_review',
            ]);

            ExecutiveReview::create([
                'research_id' => $research->id,
                'executive_id' => auth()->id(),
                'action' => 'accepted',
                'notes' => null,
            ]);

            return $research;
        });

        // Notify the researcher after the transaction succeeds
        $research->user->notify(
            new ResearchAcceptedNotification($research, $selectedCommittee)
        );

        return redirect()
            ->route('executive.index')
            ->with('success', 'Research accepted and forwarded to the selected committee successfully.');
    }




    public function requestRevision(Request $request, $id)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:2000',
        ]);

        $research = DB::transaction(function () use ($id, $validated) {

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

            return $research;
        });

        // Notify the researcher after the transaction succeeds
        $research->user->notify(
            new ResearchRevisionNotification($research, $validated['notes'])
        );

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
