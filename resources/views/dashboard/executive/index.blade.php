
@extends('layouts.executive.app')

@section('title', 'Executive Office Dashboard')

@section('body')

<div class="main-content">

    <nav class="top-navbar">

        <h5 class="mb-0 fw-bold">
            @yield('title')
        </h5>

        <div>
            <span class="text-muted">
                {{ auth()->user()->name ?? 'Executive Member' }}
            </span>
        </div>

    </nav>

    <main class="page-content">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Page Heading --}}
        <div class="mb-4">
            <h4 class="fw-bold">Dashboard Overview</h4>
            <p class="text-muted">
                Overview of research requests and their current status.
            </p>
        </div>

        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-xl col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Total Researches</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalResearches }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Pending</p>
                        <h3 class="fw-bold text-warning mb-0">
                            {{ $pendingResearches }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Under Review</p>
                        <h3 class="fw-bold text-primary mb-0">
                            {{ $underReviewResearches }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Approved</p>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $approvedResearches }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-xl col-md-4 col-sm-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-2">Rejected</p>
                        <h3 class="fw-bold text-danger mb-0">
                            {{ $rejectedResearches }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Research Requests --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Research Requests</h5>
            </div>

            <div class="card-body">

                {{-- Search and Filter --}}
                <form action="{{ request()->url() }}" method="GET" class="row g-2 mb-4">

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by title or researcher..."
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="under_review" {{ $status == 'under_review' ? 'selected' : '' }}>
                                Under Review
                            </option>
                            <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>
                                Approved
                            </option>
                            <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-search me-1"></i>
                            Search
                        </button>
                    </div>

                </form>

                {{-- Table --}}
                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Research Title</th>
                                <th>Researcher</th>
                                <th>Committee</th>
                                <th>Status</th>
                                <th>Submitted At</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($researches as $research)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $research->title }}</td>

                                    <td>
                                        {{ $research->user->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $research->committee->name ?? 'Not Assigned' }}
                                    </td>

                                    <td>
                                        @if($research->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($research->status == 'under_review')
                                            <span class="badge bg-primary">Under Review</span>
                                        @elseif($research->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($research->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $research->created_at->format('d M Y') }}
                                    </td>
                                     
                                                                  <td class="text-nowrap">
    <a href="{{ route('executive.researches.show', $research->id) }}"
       class="btn btn-sm btn-outline-primary">

        <i class="fa-solid fa-eye me-1"></i>
        View Details

    </a>
</td>
                                </tr>
                             

   

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        No research requests found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $researches->links() }}
                </div>

            </div>
        </div>

    </main>

</div>

@endsection
