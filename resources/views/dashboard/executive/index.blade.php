
@extends('layouts.executive.app')

@section('title', 'Executive Dashboard')

@section('body')

<style>
    /* Notifications */
.notification-wrapper {
    position: relative;
}

.notification-btn {
    position: relative;
    width: 40px;
    height: 40px;
    border: 1px solid #e5eaf0;
    border-radius: 9px;
    background: #fff;
    color: #155580;
    font-size: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notification-btn:hover {
    background: #edf4fa;
}

.notification-count {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #dc3545;
    color: #fff;
    font-size: 10px;
    min-width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
}

.notification-menu {
    width: 340px;
    padding: 0;
    border: 1px solid #edf0f4;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .10);
}

.notification-item {
    display: block;
    padding: 12px 15px;
    text-decoration: none;
    border-bottom: 1px solid #f0f2f5;
    white-space: normal;
}

.notification-item:hover {
    background: #f7f9fb;
}

.notification-item.unread {
    background: #edf5fb;
}

.notification-item strong {
    color: #173d5b;
    font-size: 13px;
}

.notification-item p {
    color: #718092;
    font-size: 12px;
    margin: 5px 0 0;
}

.notification-item small {
    color: #9aa5af;
    font-size: 11px;
}

.notification-empty {
    padding: 25px 15px;
    text-align: center;
    color: #84909d;
    font-size: 13px;
}
    .executive-dashboard {
        color: #26384a;
    }

    .executive-dashboard .dashboard-heading {
        margin-bottom: 28px;
    }

    .executive-dashboard .dashboard-heading h4 {
        color: #123f60;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .executive-dashboard .dashboard-heading p {
        color: #82909e;
        font-size: 14px;
        margin: 0;
    }

    .executive-dashboard .stat-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
        transition: .2s ease;
    }

    .executive-dashboard .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(24, 55, 80, .07);
    }

    .executive-dashboard .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .executive-dashboard .stat-label {
        color: #84909d;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .executive-dashboard .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #183b57;
        line-height: 1;
    }

    .executive-dashboard .requests-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 12px;
        overflow: hidden;
    }

    .executive-dashboard .requests-header {
        padding: 23px 25px;
        border-bottom: 1px solid #edf0f4;
    }

    .executive-dashboard .requests-header h5 {
        color: #173d5b;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .executive-dashboard .requests-header p {
        color: #8793a0;
        font-size: 13px;
        margin: 0;
    }

    .executive-dashboard .requests-body {
        padding: 22px 25px;
    }

    .executive-dashboard .form-control,
    .executive-dashboard .form-select {
        border-color: #e5eaf0;
        border-radius: 8px;
        min-height: 43px;
        font-size: 13px;
    }

    .executive-dashboard .form-control:focus,
    .executive-dashboard .form-select:focus {
        border-color: #1b6ca8;
        box-shadow: 0 0 0 3px rgba(27, 108, 168, .09);
    }

    .executive-dashboard .search-btn {
        background: #155580;
        border: 0;
        border-radius: 8px;
        min-height: 43px;
        font-size: 13px;
        font-weight: 600;
    }

    .executive-dashboard .table {
        margin-bottom: 0;
    }

    .executive-dashboard .table thead th {
        background: #f7f9fb;
        color: #718092;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 13px;
        border-bottom: 1px solid #e9edf2;
        white-space: nowrap;
    }

    .executive-dashboard .table tbody td {
        padding: 16px 13px;
        border-color: #f0f2f5;
        font-size: 13px;
        color: #596979;
    }

    .executive-dashboard .research-title {
        color: #24435e;
        font-weight: 600;
    }

    .executive-dashboard .status-badge {
        padding: 7px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .executive-dashboard .view-btn {
        border: 1px solid #d8e5ef;
        color: #155580;
        border-radius: 7px;
        font-size: 12px;
        padding: 6px 12px;
        white-space: nowrap;
    }

    .executive-dashboard .view-btn:hover {
        background: #155580;
        color: #fff;
    }

    .executive-dashboard .empty-state {
        padding: 55px 15px;
        text-align: center;
    }

    .executive-dashboard .empty-state i {
        font-size: 35px;
        color: #bdc9d4;
        margin-bottom: 15px;
    }

    .executive-dashboard .empty-state p {
        color: #84909d;
        font-size: 13px;
        margin: 0;
    }

    @media(max-width: 767px) {
        .executive-dashboard .requests-header,
        .executive-dashboard .requests-body {
            padding: 18px;
        }
    }
</style>

<div class="main-content">
    <nav class="top-navbar d-flex justify-content-between align-items-center">

    <h5 class="mb-0 fw-bold">Executive Dashboard</h5>

    <div class="d-flex align-items-center gap-3">

        {{-- Notifications --}}
        <div class="dropdown notification-wrapper">

            <button
                class="notification-btn"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
                title="Notifications">

                <i class="fa-regular fa-bell"></i>

                @if($unreadNotificationsCount > 0)
                    <span class="notification-count">
                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                    </span>
                @endif

            </button>

            <div class="dropdown-menu dropdown-menu-end notification-menu">

                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom">

                    <strong style="color:#173d5b;">
                        Notifications
                    </strong>

                    @if($unreadNotificationsCount > 0)
                        <form
                            action="{{ route('executive.notifications.readAll') }}"
                            method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-link p-0 text-decoration-none"
                                style="font-size:11px;">

                                Mark all as read

                            </button>

                        </form>
                    @endif

                </div>

                @forelse($notifications as $notification)

                    <a
                        href="{{ route('executive.notifications.read', $notification->id) }}"
                        class="notification-item {{ $notification->read_at ? '' : 'unread' }}">

                        <div class="d-flex justify-content-between align-items-center">

                            <strong>
                                {{ $notification->data['title'] ?? 'Notification' }}
                            </strong>

                            @if(!$notification->read_at)
                                <span class="badge bg-primary">New</span>
                            @endif

                        </div>

                        <p>
                            {{ $notification->data['message'] ?? '' }}
                        </p>

                        <small>
                            {{ $notification->created_at->diffForHumans() }}
                        </small>

                    </a>

                @empty

                    <div class="notification-empty">
                        <i class="fa-regular fa-bell-slash d-block mb-2 fs-4"></i>
                        No notifications yet.
                    </div>

                @endforelse

            </div>

        </div>

        {{-- User Name --}}
        <span class="text-muted">
            {{ auth()->user()->name ?? 'Executive Member' }}
        </span>

    </div>

</nav>

    <main class="page-content executive-dashboard">

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Heading --}}
        <div class="dashboard-heading">
            <h4>Dashboard Overview</h4>
            <p>
                Manage incoming research submissions and follow up on required actions.
            </p>
        </div>

        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            {{-- Total Active Requests --}}
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Open Requests</p>
                            <h3 class="stat-number">
                                {{ $totalResearches }}
                            </h3>
                        </div>

                        <div class="stat-icon"
                             style="background:#edf4fa;color:#155580;">
                            <i class="fa-solid fa-inbox"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pending --}}
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Pending Requests</p>
                            <h3 class="stat-number" style="color:#d69b19;">
                                {{ $pendingResearches }}
                            </h3>
                        </div>

                        <div class="stat-icon"
                             style="background:#fff8e8;color:#d69b19;">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Revision Required --}}
            <div class="col-xl-4 col-md-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label">Revision Required</p>
                            <h3 class="stat-number" style="color:#1599a8;">
                                {{ $revisionRequiredResearches }}
                            </h3>
                        </div>

                        <div class="stat-icon"
                             style="background:#eaf8f9;color:#1599a8;">
                            <i class="fa-solid fa-rotate-left"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Research Requests --}}
        <div class="requests-card">

            <div class="requests-header">
                <h5>Research Requests</h5>
                <p>
                    Researches that require attention from the Executive Office.
                </p>
            </div>

            <div class="requests-body">

                {{-- Search and Filter --}}
                <form action="{{ request()->url() }}"
                      method="GET"
                      class="row g-2 mb-4">

                    <div class="col-lg-6">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by research title or researcher..."
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-lg-4">
                        <select name="status" class="form-select">

                            <option value="">All Requests</option>

                            <option value="pending"
                                {{ $status == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="revision_required"
                                {{ $status == 'revision_required' ? 'selected' : '' }}>
                                Revision Required
                            </option>

                        </select>
                    </div>

                    <div class="col-lg-2">
                        <button type="submit"
                                class="btn btn-primary search-btn w-100">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                            Search
                        </button>
                    </div>

                </form>

                {{-- Research Table --}}
                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Research</th>
                                <th>Researcher</th>
                                <th>Committee</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($researches as $research)

                                <tr>

                                    <td class="text-muted">
                                        {{ $researches->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="research-title">
                                            {{ $research->title }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $research->user->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $research->committee->name ?? 'Not Assigned' }}
                                    </td>

                                    <td>

                                        @if($research->status == 'pending')
                                            <span class="badge bg-warning text-dark status-badge">
                                                Pending
                                            </span>

                                        @elseif($research->status == 'revision_required')
                                            <span class="badge bg-info text-dark status-badge">
                                                Revision Required
                                            </span>
                                        @endif

                                    </td>

                                    <td class="text-muted">
                                        {{ $research->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('executive.researches.show', $research->id) }}"
                                            class="btn view-btn"
                                        >
                                            <i class="fa-regular fa-eye me-1"></i>
                                            View
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fa-regular fa-folder-open d-block"></i>
                                            <p>
                                                No research requests require attention right now.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $researches->links() }}
                </div>

            </div>
        </div>

    </main>
</div>

@endsection
