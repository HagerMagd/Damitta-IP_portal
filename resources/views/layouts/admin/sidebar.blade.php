
<aside class="sidebar">

    {{-- Sidebar Brand --}}
    <div class="sidebar-brand">

        <div class="brand-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div>
            <div class="brand-title">
                Damietta IP Portal
            </div>

            <div class="brand-subtitle">
                Intellectual Property System
            </div>
        </div>

    </div>

    {{-- Main Menu --}}
    <div class="sidebar-section-title">
        Main Menu
    </div>

    <nav class="sidebar-menu">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard.home') }}"
           class="{{ request()->routeIs('admin.dashboard.home') ? 'active' : '' }}">
            <i class="fa-solid fa-grid-2"></i>
            <span>Dashboard</span>
        </a>

        {{-- User Management --}}
        <a href="{{ route('admin.users.index') }}"
           class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            <span>User Management</span>
        </a>

        {{-- Students --}}
        <a href="{{ route('admin.students.index') }}"
           class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Students</span>
        </a>

        {{-- Executive Office Members --}}
        <a href="{{ route('admin.executive-members.index') }}"
           class="{{ request()->routeIs('admin.executive-members.*') ? 'active' : '' }}">
            <i class="fa-solid fa-building-columns"></i>
            <span>Executive Office Members</span>
        </a>

        {{-- Committee Members --}}
        <a href="{{ route('admin.committee-members.index') }}"
           class="{{ request()->routeIs('admin.committee-members.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users-gear"></i>
            <span>Committee Members</span>
        </a>

        {{-- Ethics Committee Members --}}
        <a href="{{ route('admin.ethics-committee-members.index') }}"
           class="{{ request()->routeIs('admin.ethics-committee-members.*') ? 'active' : '' }}">
            <i class="fa-solid fa-scale-balanced"></i>
            <span>Ethics Committee Members</span>
        </a>

        {{-- Intellectual Property --}}
        <div class="sidebar-section-title px-2">
            Intellectual Property
        </div>

        <a href="#">
            <i class="fa-solid fa-file-shield"></i>
            <span>Research Management</span>
            <span class="menu-badge">32</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-link"></i>
            <span>Blockchain Records</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-bell"></i>
            <span>Notifications</span>
            <span class="menu-badge">7</span>
        </a>

        {{-- System --}}
        <div class="sidebar-section-title px-2">
            System
        </div>

        <a href="#">
            <i class="fa-solid fa-chart-column"></i>
            <span>Reports &amp; Statistics</span>
        </a>

        <a href="#">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

        {{-- Logout --}}
        <a href="#"
           onclick="event.preventDefault();
                    document.getElementById('sidebar-logout-form').submit();">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>

        <form id="sidebar-logout-form"
              action="{{ route('logout') }}"
              method="POST"
              class="d-none">
            @csrf
        </form>

    </nav>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">

        <div class="sidebar-footer-card">

            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-circle-check text-success"></i>

                <strong style="font-size: 11px;">
                    System Operational
                </strong>
            </div>

            <small>
                All portal services are running normally.
            </small>

        </div>

    </div>

</aside>
