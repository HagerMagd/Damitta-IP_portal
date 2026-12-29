
@extends('layouts.dashboard.app')

@section('title', 'Research Details')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-1">Research Details</h2>
            <p class="text-muted mb-0">View your research information and uploaded files.</p>
        </div>

        <a href="{{ route('student.dashboard.projects.index') }}"
            class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Back to My Projects
        </a>
    </div>

    <!-- Research Information -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Research Information</h5>
        </div>

        <div class="card-body">

            <div class="mb-4">
                <label class="text-muted small">Research Title</label>
                <h5 class="fw-bold">{{ $research->title }}</h5>
            </div>

            <div class="mb-4">
                <label class="text-muted small">Description</label>
                <p class="mb-0">{{ $research->desc }}</p>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="text-muted small">Specialization</label>
                    <p class="fw-semibold">
                        {{ $research->specialization->name ?? 'Not Assigned' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Committee</label>
                    <p class="fw-semibold">
                        {{ $research->committee->name ?? 'Not Assigned' }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Submission Date</label>
                    <p class="fw-semibold">
                        {{ $research->created_at->format('d M Y') }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Current Status</label>
                    <p class="fw-semibold">
                        {{ str_replace('_', ' ', ucfirst($research->status)) }}
                    </p>
                </div>

                <div class="col-md-4">
                    <label class="text-muted small">Research ID</label>
                    <p class="fw-semibold">{{ $research->id }}</p>
                </div>

            </div>
        </div>
    </div>

    <!-- Executive Revision Notes -->
    @php
        $revisionRequest = $research->executive_reviews
            ->where('action', 'revision_requested')
            ->sortByDesc('created_at')
            ->first();
    @endphp

    @if($revisionRequest)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Executive Office Notes</h5>
            </div>

            <div class="card-body">
                <div class="alert alert-warning mb-0">
                    {{ $revisionRequest->notes }}
                </div>
            </div>
        </div>
    @endif

    <!-- Uploaded Files -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Uploaded Files</h5>
        </div>

        <div class="card-body">

            @forelse($research->researchesfiles as $file)

                <div class="d-flex justify-content-between align-items-center flex-wrap border rounded p-3 mb-3">

                    <div>
                        <div class="fw-semibold">
                            <i class="fa-solid fa-file me-2 text-primary"></i>
                            {{ $file->file_name }}
                        </div>

                        <small class="text-muted">
                            {{ ucwords(str_replace('_', ' ', $file->category)) }}
                            |
                            {{ $file->created_at->format('d M Y') }}
                        </small>
                    </div>

                    <a href="{{ route('student.dashboard.projects.files.download', [$research->id, $file->id]) }}"
                        class="btn btn-sm btn-outline-primary mt-2 mt-md-0">
                        <i class="fa-solid fa-download me-1"></i>
                        Download
                    </a>

                </div>

            @empty

                <p class="text-muted text-center mb-0">
                    No files have been uploaded.
                </p>

            @endforelse

        </div>
    </div>

    <div class="d-flex justify-content-end">

        @if($research->status === 'revision_required')
            <a href="{{ route('student.dashboard.projects.edit', $research->id) }}"
                class="btn btn-primary">
                <i class="fa-solid fa-pen me-2"></i>
                Edit Research
            </a>
        @endif

    </div>

</div>

@endsection
