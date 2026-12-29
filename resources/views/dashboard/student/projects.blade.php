@extends('layouts.dashboard.app')

@section('title', 'My Projects')

@section('content')

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="page-title">My Projects</h2>
            <p class="page-subtitle">
                Manage and track all your submitted research projects.
            </p>
        </div>

        <a href="#" class="btn btn-primary submit-btn">
            <i class="fa-solid fa-plus me-2"></i>
            Submit New Project
        </a>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <div>
                    <h3>{{ auth()->user()->researchs()->count() }}</h3>
                    <span>Total Projects</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <h3>{{ auth()->user()->researchs()->where('status', 'under_review')->count() }}</h3>
                    <span>Under Review</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h3>{{ auth()->user()->researchs()->where('status', 'approved')->count() }}</h3>
                    <span>Approved</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card stat-card">
                <div class="stat-icon red">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <h3>{{ auth()->user()->researchs()->where('status', 'rejected')->count() }}</h3>
                    <span>Rejected</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Search & Filter -->
    <div class="dashboard-card mb-4">
        <div class="row g-3 align-items-end">

            <div class="col-lg-4">
                <label class="form-label">Search</label>
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="form-control"
                        placeholder="Search by project title...">
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label">Status</label>
                <select class="form-select">
                    <option>All</option>
                    <option>Approved</option>
                    <option>Under Review</option>
                    <option>Pending</option>
                    <option>Revision Required</option>
                    <option>Rejected</option>
                </select>
            </div>

            <div class="col-lg-3 col-md-4">
                <label class="form-label">Committee</label>
                <select class="form-select">
                    <option>All Committees</option>
                    <option>Computer Science</option>
                    <option>Engineering</option>
                    <option>Medicine</option>
                    <option>Business</option>
                </select>
            </div>

            <div class="col-lg-2 col-md-4">
                <label class="form-label">Sort By</label>
                <select class="form-select">
                    <option>Newest</option>
                    <option>Oldest</option>
                    <option>Status</option>
                </select>
            </div>

            <div class="col-lg-1">
                <button type="button" class="btn btn-outline-secondary w-100">
                    <i class="fa-solid fa-rotate"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- Projects Table -->
    <div class="dashboard-card">

        <div class="table-responsive">
            <table class="table project-table align-middle">

                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Upload Date</th>
                        <th>Committee</th>
                        <th>Status</th>
                        <th>Blockchain</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse (auth()->user()->researchs as $researchs)

                        @php
                            $status = [
                                'pending' => [
                                    'class' => 'pending',
                                    'text' => 'Pending',
                                ],

                                'under_review' => [
                                    'class' => 'review',
                                    'text' => 'Under Review',
                                ],

                                'revision_required' => [
                                    'class' => 'rejected',
                                    'text' => 'Revision Required',
                                ],

                                'approved' => [
                                    'class' => 'approved',
                                    'text' => 'Approved',
                                ],

                                'rejected' => [
                                    'class' => 'rejected',
                                    'text' => 'Rejected',
                                ],
                            ];
                        @endphp

                        <tr>

                            <!-- Project -->
                            <td>
                                <div class="project-info">
                                    <div class="project-icon">
                                        <i class="fa-solid fa-file-code"></i>
                                    </div>

                                    <div>
                                        <h6>{{ $researchs->title }}</h6>
                                    </div>
                                </div>
                            </td>

                            <!-- Upload Date -->
                            <td>
                                {{ $researchs->created_at->format('d M Y') }}
                            </td>

                            <!-- Committee -->
                            <td>
                                {{ $researchs->committee->name ?? 'Not Assigned' }}
                            </td>

                            <!-- Research Status -->
                            <td>
                                <span class="status {{ $status[$researchs->status]['class'] ?? 'pending' }}">
                                    {{ $status[$researchs->status]['text'] ?? $researchs->status }}
                                </span>
                            </td>

                            <!-- Blockchain -->
                            <td>
                                <span class="blockchain">
                                    <i class="fa-solid fa-clock"></i>
                                    Not Registered
                                </span>
                            </td>

@php
    $mainResearchFile = $researchs->researchesfiles
        ->where('category', 'main_research')
        ->sortByDesc('created_at')
        ->first();
@endphp

<td>
    <div class="action-buttons">

        <!-- View -->
        <a href="{{ route('student.dashboard.projects.show', $researchs->id) }}"
            class="action-btn view"
            title="View Research">
            <i class="fa-solid fa-eye"></i>
        </a>

        <!-- Edit -->
        @if ($researchs->status === 'revision_required')
            <a href="{{ route('student.dashboard.projects.edit', $researchs->id) }}"
                class="action-btn edit"
                title="Edit Research">
                <i class="fa-solid fa-pen"></i>
            </a>
        @endif

        <!-- Download Main Research -->
        @if ($mainResearchFile)
            <a href="{{ route('student.dashboard.projects.files.download', [$researchs->id, $mainResearchFile->id]) }}"
                class="action-btn download"
                title="Download Main Research">
                <i class="fa-solid fa-download"></i>
            </a>
        @endif

    </div>
</td>


                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <span class="blockchain rejected">
                                    You have not submitted any project yet.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mt-4">

            <small class="text-muted">
                Showing {{ auth()->user()->researchs()->count() }} Projects
            </small>

        </div>

    </div>

@endsection

@push('js')

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const searchInput = document.querySelector(".search-box input");
            const statusFilter = document.querySelectorAll(".form-select")[0];
            const resetBtn = document.querySelector(".btn-outline-secondary");
            const rows = document.querySelectorAll(".project-table tbody tr");

            function filterProjects() {

                const keyword = searchInput.value.toLowerCase().trim();
                const status = statusFilter.value.toLowerCase();

                rows.forEach(row => {

                    const projectElement = row.querySelector("h6");
                    const statusElement = row.querySelector(".status");

                    // Skip the empty-state row
                    if (!projectElement || !statusElement) {
                        return;
                    }

                    const project = projectElement.textContent.toLowerCase();
                    const rowStatus = statusElement.textContent.toLowerCase().trim();

                    const matchProject = project.includes(keyword);

                    const matchStatus =
                        status === "all" ||
                        rowStatus.includes(status);

                    row.style.display =
                        matchProject && matchStatus ? "" : "none";

                });
            }

            searchInput.addEventListener("keyup", filterProjects);

            statusFilter.addEventListener("change", filterProjects);

            resetBtn.addEventListener("click", function() {

                searchInput.value = "";
                statusFilter.selectedIndex = 0;

                rows.forEach(row => {
                    row.style.display = "";
                });

            });

            const actionButtons = document.querySelectorAll(".action-btn");

            actionButtons.forEach(btn => {

                btn.addEventListener("mouseenter", function() {
                    this.style.transform = "scale(1.08)";
                });

                btn.addEventListener("mouseleave", function() {
                    this.style.transform = "scale(1)";
                });

            });

        });
    </script>

@endpush
