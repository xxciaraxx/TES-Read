{{-- resources/views/teacher/partials/sidebar.blade.php --}}
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <span class="sidebar-logo-icon">📚</span>
            <div>
                <div class="sidebar-title">TESRead</div>
                <div class="sidebar-subtitle">Teacher Portal</div>
            </div>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="{{ route('teacher.dashboard') }}" class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <span class="nav-item-icon">📊</span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('teacher.students.create') }}" class="nav-item {{ request()->routeIs('teacher.students.create') ? 'active' : '' }}">
            <span class="nav-item-icon">➕</span>
            <span>Add Student</span>
        </a>
        <a href="{{ route('teacher.students') }}" class="nav-item {{ request()->routeIs('teacher.students') || request()->routeIs('teacher.students.show') || request()->routeIs('teacher.students.edit') ? 'active' : '' }}">
            <span class="nav-item-icon">👥</span>
            <span>My Students</span>
        </a>
        <a href="{{ route('teacher.reading-sessions') }}" class="nav-item {{ request()->routeIs('teacher.reading-sessions*') ? 'active' : '' }}">
            <span class="nav-item-icon">📖</span>
            <span>Reading Sessions</span>
        </a>
        <a href="{{ route('teacher.reports') }}" class="nav-item {{ request()->routeIs('teacher.reports*') ? 'active' : '' }}">
            <span class="nav-item-icon">📈</span>
            <span>Reports</span>
        </a>
    </nav>

    <div class="logout-section">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <span>🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>