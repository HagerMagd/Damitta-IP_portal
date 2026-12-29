
@extends('layouts.executive.app')

@section('title', 'Research Details')

@section('body')

<div class="main-content">

    {{-- Top Navbar --}}
    <nav class="top-navbar">
        <h5 class="mb-0 fw-bold">Research Details</h5>

        <span class="text-muted">
            {{ auth()->user()->name ?? 'Executive Member' }}
        </span>
    </nav>

    <main class="page-content">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>
                <a href="{{ route('executive.index') }}"
                   class="text-decoration-none text-muted small">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Back to Dashboard
                </a>

                <h4 class="fw-bold mt-2 mb-1">
                    {{ $research->title }}
                </h4>

                <span class="text-muted small">
                    Research #{{ $research->id }}
                    <span class="mx-2">|</span>
                    Submitted {{ $research->created_at->format('d M Y') }}
                </span>
            </div>

            <div>
                @if($research->status == 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2">
                        Pending
                    </span>
                @elseif($research->status == 'under_review')
                    <span class="badge bg-primary px-3 py-2">
                        Under Review
                    </span>
                @elseif($research->status == 'revision_required')
                    <span class="badge bg-warning text-dark px-3 py-2">
                        Revision Required
                    </span>
                @elseif($research->status == 'committee_review')
                    <span class="badge bg-info text-dark px-3 py-2">
                        Committee Review
                    </span>
                @elseif($research->status == 'approved')
                    <span class="badge bg-success px-3 py-2">
                        Approved
                    </span>
                @elseif($research->status == 'rejected')
                    <span class="badge bg-danger px-3 py-2">
                        Rejected
                    </span>
                @endif
            </div>

        </div>


        <div class="row g-4">

            {{-- Main Content --}}
            <div class="col-lg-8">

                {{-- Research Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-file-lines text-primary me-2"></i>
                            Research Information
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="text-muted small mb-1">
                                Research Title
                            </label>

                            <h6 class="fw-bold mb-0">
                                {{ $research->title }}
                            </h6>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small mb-1">
                                Description
                            </label>

                            <p class="mb-0 text-secondary">
                                {{ $research->desc ?: 'No description provided.' }}
                            </p>
                        </div>

                        <div class="border-top pt-3 mt-3">

                            <label class="text-muted small mb-2">
                                Research Hash
                            </label>

                            <div class="bg-light rounded p-2 text-break small">
                                {{ $research->hash }}
                            </div>

                        </div>

                    </div>
                </div>


                {{-- Attached Files --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-paperclip text-primary me-2"></i>
                            Attached Files
                        </h6>

                        <span class="badge bg-light text-dark">
                            {{ $research->researchesfiles->count() }} Files
                        </span>

                    </div>

                    <div class="card-body p-0">

                        @forelse($research->researchesfiles as $file)

                            @php
                                $extension = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
                            @endphp

                            <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="text-primary fs-4">
                                        @if($extension == 'pdf')
                                            <i class="fa-solid fa-file-pdf"></i>
                                        @elseif(in_array($extension, ['doc', 'docx']))
                                            <i class="fa-solid fa-file-word"></i>
                                        @else
                                            <i class="fa-solid fa-file-image"></i>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="fw-semibold small mb-1">
                                            {{ $file->file_name }}
                                        </p>

                                        <small class="text-muted">
                                            {{ str_replace('_', ' ', $file->category) }}
                                            · {{ strtoupper($extension) }}
                                        </small>
                                    </div>

                                </div>

                                <div>

                                    @if(in_array($extension, ['pdf', 'jpg', 'jpeg', 'png']))

                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#filePreviewModal"
                                            data-preview-url="{{ route('executive.researches.preview', [$research->id, $file->id]) }}"
                                        >
                                            <i class="fa-solid fa-eye me-1"></i>
                                            Preview
                                        </button>

                                    @elseif(in_array($extension, ['doc', 'docx']))

                                        <a
                                            href="{{ route('executive.researches.preview', [$research->id, $file->id]) }}"
                                            class="btn btn-outline-success btn-sm"
                                        >
                                            <i class="fa-solid fa-download me-1"></i>
                                            Download
                                        </a>

                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="p-3 text-muted small">
                                No files attached to this research.
                            </div>

                        @endforelse

                    </div>
                </div>

            </div>


            {{-- Sidebar --}}
            <div class="col-lg-4">

                {{-- Researcher Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-user text-primary me-2"></i>
                            Researcher Information
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="text-muted small">Full Name</label>
                            <p class="fw-semibold mb-0">
                                {{ $research->user->name ?? 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-muted small">Email Address</label>
                            <p class="fw-semibold mb-0 text-break">
                                {{ $research->user->email ?? 'N/A' }}
                            </p>
                        </div>

                    </div>
                </div>


                {{-- Committee Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fa-solid fa-users text-primary me-2"></i>
                            Committee Information
                        </h6>
                    </div>

                    <div class="card-body">

                        {{-- Research Specialization --}}
                        <div class="mb-3">
                            <label class="text-muted small">
                                Research Specialization
                            </label>

                            <p class="fw-semibold mb-0">
                                {{ $research->specialization->name ?? 'Not Specified' }}
                            </p>
                        </div>

                        <hr>

                        {{-- Assigned Committee --}}
                        <div class="mb-3">
                            <label class="text-muted small">
                                Assigned Committee
                            </label>

                            <p class="fw-semibold mb-0">
                                {{ $research->committee->name ?? 'Not Assigned Yet' }}
                            </p>
                        </div>

                        <hr>

                        {{-- Suggested Committee --}}
                        <div>
                            <label class="text-muted small">
                                Suggested Intellectual Committee
                            </label>

                            @if($suggestedCommittee)

                                <p class="fw-semibold text-primary mb-1">
                                    <i class="fa-solid fa-lightbulb me-1"></i>
                                    {{ $suggestedCommittee->name }}
                                </p>

                                <small class="text-muted">
                                    Suggested based on the research specialization.
                                </small>

                            @else

                                <p class="text-warning small mb-0">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i>
                                    No matching intellectual committee found.
                                </p>

                            @endif
                        </div>

                    </div>
                </div>


{{-- Executive Decision --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="fa-solid fa-gavel text-primary me-2"></i>
            Executive Decision
        </h6>
    </div>

    <div class="card-body">

        @if($research->status == 'pending')

            <p class="text-muted small mb-3">
                Review the research, select the appropriate intellectual committee, and forward it for review.
            </p>

            {{-- Accept Research Form --}}
            <form action="{{ route('executive.researches.accept', $research->id) }}"
                  method="POST"
                  class="mb-3">

                @csrf

                <div class="mb-3">

                    <label class="form-label small fw-semibold">
                        Select Intellectual Committee
                    </label>

                    <select
                        name="committee_id"
                        class="form-select @error('committee_id') is-invalid @enderror"
                        required
                    >

                        <option value="">Choose a committee</option>

                        @foreach($committees as $committee)

                            <option
                                value="{{ $committee->id }}"
                                {{ old('committee_id', $suggestedCommittee->id ?? '') == $committee->id ? 'selected' : '' }}
                            >
                                {{ $committee->name }}
                                @if($suggestedCommittee && $suggestedCommittee->id == $committee->id)
                                    (Suggested)
                                @endif
                            </option>

                        @endforeach

                    </select>

                    @error('committee_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    @if($suggestedCommittee)
                        <small class="text-muted d-block mt-2">
                            <i class="fa-solid fa-lightbulb text-warning me-1"></i>
                            Suggested based on the research specialization.
                        </small>
                    @else
                        <small class="text-warning d-block mt-2">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            No matching committee was found for this specialization. Please select a committee manually.
                        </small>
                    @endif

                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="fa-solid fa-check-circle me-1"></i>
                    Accept & Forward to Committee
                </button>

            </form>

            <hr>

            {{-- Request Revision Form --}}
            <form action="{{ route('executive.researches.requestRevision', $research->id) }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label small fw-semibold">
                        Revision Reason
                    </label>

                    <textarea
                        name="notes"
                        class="form-control form-control-sm @error('notes') is-invalid @enderror"
                        rows="3"
                        placeholder="Enter the reason for requesting revisions..."
                        required
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-warning w-100">
                    <i class="fa-solid fa-rotate-left me-1"></i>
                    Request Revision
                </button>

            </form>

        @else

            <div class="text-center py-3">

                <i class="fa-solid fa-circle-check text-success fs-3 mb-2"></i>

                <p class="fw-semibold mb-1">
                    No Action Available
                </p>

                <p class="text-muted small mb-0">
                    This research has already moved to another stage.
                </p>

            </div>

        @endif

    </div>
</div>

            </div>

        </div>


{{-- Executive Review History --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>
            Executive Review History
        </h6>
    </div>

    <div class="card-body">

        @forelse($research->executive_reviews as $review)

            <div class="d-flex gap-3 mb-4">

                <div>
                    @if($review->action == 'accepted')
                        <span class="badge bg-success rounded-circle p-2">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    @else
                        <span class="badge bg-warning text-dark rounded-circle p-2">
                            <i class="fa-solid fa-rotate-left"></i>
                        </span>
                    @endif
                </div>

                <div class="flex-grow-1">

                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <h6 class="fw-semibold mb-1">
                            {{ $review->action == 'accepted' ? 'Research Accepted' : 'Revision Requested' }}
                        </h6>

                        <small class="text-muted">
                            {{ $review->created_at->format('d M Y - h:i A') }}
                        </small>

                    </div>

                    <p class="text-muted small mb-1">
                        By:
                        {{ $review->executive->name ?? 'Unknown Executive' }}
                    </p>

                    @if($review->notes)
                        <div class="bg-light rounded p-3 mt-2">
                            <small class="fw-semibold text-muted d-block mb-1">
                                Notes
                            </small>

                            <p class="mb-0 small">
                                {{ $review->notes }}
                            </p>
                        </div>
                    @endif

                </div>

            </div>

            @if(!$loop->last)
                <hr>
            @endif

        @empty

            <div class="text-center py-4">

                <i class="fa-solid fa-clock-rotate-left text-muted fs-3 mb-2"></i>

                <p class="text-muted mb-0">
                    No executive reviews have been recorded yet.
                </p>

            </div>

        @endforelse

    </div>
</div>

        {{-- File Preview Modal --}}
        <div class="modal fade" id="filePreviewModal" tabindex="-1">

            <div class="modal-dialog modal-xl modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">File Preview</h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body p-0">

                        <iframe
                            id="filePreviewFrame"
                            src=""
                            width="100%"
                            height="650"
                            style="border: none;">
                        </iframe>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

@endsection


@push('scripts')

<script>
    const previewModal = document.getElementById('filePreviewModal');
    const previewFrame = document.getElementById('filePreviewFrame');

    previewModal.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;
        const fileUrl = button.getAttribute('data-preview-url');

        previewFrame.src = fileUrl;

    });

    previewModal.addEventListener('hidden.bs.modal', function () {

        previewFrame.src = '';

    });
</script>

@endpush
