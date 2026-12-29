@extends('layouts.dashboard.app')

@section('title', 'Edit Research')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h4 class="fw-bold">Edit Research</h4>
        <p class="text-muted">
            Update your research according to the Executive Office comments.
        </p>
    </div>

    {{-- Revision Notes --}}
    <div class="card border-warning mb-4">
        <div class="card-header bg-warning bg-opacity-10 fw-bold">
            Executive Office Revision Notes
        </div>

        <div class="card-body">
            @if($revisionRequest)
                <p class="mb-2">
                    {{ $revisionRequest->notes }}
                </p>

                <small class="text-muted">
                    Requested on:
                    {{ $revisionRequest->created_at->format('d M Y - h:i A') }}
                </small>
            @else
                <p class="text-muted mb-0">
                    No revision notes available.
                </p>
            @endif
        </div>
    </div>

    <form action="{{ route('student.dashboard.projects.update', $research->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Research Information --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Research Information</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Research Title</label>

                    <input type="text"
                           name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $research->title) }}">

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="desc"
                              rows="4"
                              class="form-control @error('desc') is-invalid @enderror">{{ old('desc', $research->desc) }}</textarea>

                    @error('desc')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Specialization</label>

                    <select name="specialization_id"
                            class="form-select @error('specialization_id') is-invalid @enderror">

                        @foreach($specializations as $specialization)
                            <option value="{{ $specialization->id }}"
                                {{ old('specialization_id', $research->specialization_id) == $specialization->id ? 'selected' : '' }}>
                                {{ $specialization->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('specialization_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Current Files --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Currently Uploaded Files</h5>
            </div>

            <div class="card-body">

                @foreach($research->researchesfiles as $file)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <span class="fw-semibold">
                                {{ ucfirst(str_replace('_', ' ', $file->category)) }}
                            </span>

                            <div class="small text-muted">
                                {{ $file->file_name }}
                            </div>
                        </div>

                        <span class="badge bg-secondary">
                            Existing File
                        </span>
                    </div>
                @endforeach

            </div>
        </div>

        {{-- Upload Updated Files --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="fw-bold mb-0">Upload Updated Files</h5>
            </div>

            <div class="card-body">

                <p class="text-muted small">
                    Upload only the files that need to be modified.
                    Previous versions will be kept in the system.
                </p>

                <div class="mb-3">
                    <label class="form-label">Updated Main Research</label>
                    <input type="file"
                           name="main_research"
                           class="form-control @error('main_research') is-invalid @enderror"
                           accept=".pdf,.doc,.docx">

                    @error('main_research')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Updated Registration Form</label>
                    <input type="file"
                           name="registration_form"
                           class="form-control @error('registration_form') is-invalid @enderror"
                           accept=".pdf,.doc,.docx">

                    @error('registration_form')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Updated Ethics Document</label>
                    <input type="file"
                           name="ethics_document"
                           class="form-control @error('ethics_document') is-invalid @enderror"
                           accept=".pdf,.doc,.docx">

                    @error('ethics_document')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Updated Supporting Documents</label>
                    <input type="file"
                           name="supporting_documents[]"
                           class="form-control @error('supporting_documents.*') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                           multiple>

                    @error('supporting_documents.*')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('student.dashboard.projects.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Submit Updated Research
            </button>

        </div>

    </form>

</div>

@endsection
