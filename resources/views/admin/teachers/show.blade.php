<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $teacher->name }} - TESRead Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --raw-umber: #863c00; --amber-flame: #ffb000; --ruby-red: #a4031f; --blue: #1600ff; --dark-brown: #2a1810; --sidebar-bg: #1a1410; --sidebar-hover: #2a1f18; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Work Sans', sans-serif; background: #f5f1eb; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f0a08 100%); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 1000; box-shadow: 4px 0 12px rgba(0,0,0,.3); }
        .sidebar-header { padding: 28px 24px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .sidebar-logo-icon { font-size: 28px; }
        .sidebar-title { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 900; background: linear-gradient(135deg, var(--amber-flame), white); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .sidebar-subtitle { font-size: 11px; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: 1px; }
        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 14px 24px; color: rgba(255,255,255,.7); text-decoration: none; transition: all .3s; font-size: 14px; font-weight: 500; border-left: 3px solid transparent; }
        .nav-item:hover { background: var(--sidebar-hover); color: white; border-left-color: var(--amber-flame); }
        .nav-item.active { background: var(--sidebar-hover); color: white; border-left-color: var(--ruby-red); }
        .nav-item-icon { font-size: 20px; width: 24px; text-align: center; }
        .logout-section { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,.1); }
        .btn-logout { width: 100%; padding: 12px; background: transparent; color: rgba(255,255,255,.7); border: 2px solid rgba(255,255,255,.2); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all .3s; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-logout:hover { background: var(--ruby-red); color: white; border-color: var(--ruby-red); }
        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 32px; border-bottom: 2px solid #e5d9c7; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .menu-toggle { display: none; padding: 8px 16px; background: var(--ruby-red); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--dark-brown); }
        .user-info-header { display: flex; align-items: center; gap: 12px; }
        .user-avatar-header { width: 40px; height: 40px; background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--ruby-red); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all .2s; margin-bottom: 24px; }
        .btn-back:hover { background: #e5d9c7; }

        /* Profile */
        .profile-card { background: white; border-radius: 16px; padding: 28px; border: 2px solid #e5d9c7; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 24px; flex-wrap: wrap; }
        .profile-avatar { width: 80px; height: 80px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 900; font-size: 32px; flex-shrink: 0; }
        .profile-info { flex: 1; min-width: 200px; }
        .profile-name { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--dark-brown); margin-bottom: 6px; }
        .profile-email { font-size: 14px; color: #6b5d4f; margin-bottom: 12px; }
        .profile-meta { display: flex; gap: 10px; flex-wrap: wrap; }
        .meta-badge { padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .badge-teacher { background: #e8e4ff; color: #3d00b3; }
        .badge-active { background: #d4edda; color: #155724; }
        .badge-count { background: #fff3cd; color: #856404; }
        .profile-actions { display: flex; gap: 10px; align-items: center; }

        .btn-edit { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all .2s; }
        .btn-edit:hover { background: #e5d9c7; }
        .btn-delete { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: transparent; color: var(--ruby-red); border: 2px solid #f8d7da; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; }
        .btn-delete:hover { background: #f8d7da; }

        /* Students table */
        .section-card { background: white; border-radius: 16px; padding: 28px; border: 2px solid #e5d9c7; margin-bottom: 24px; }
        .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .section-icon { font-size: 22px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: var(--dark-brown); }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead { background: var(--dark-brown); color: white; }
        .data-table th { padding: 12px 16px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: .5px; }
        .data-table td { padding: 14px 16px; border-bottom: 1px solid #f5f1eb; font-size: 14px; color: #4a4039; }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #faf8f5; }

        .badge-on-track { background: #d4edda; color: #155724; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-needs-support { background: #f8d7da; color: #721c24; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }

        .empty-state { text-align: center; padding: 40px 20px; color: #8b7d6f; }
        .empty-icon { font-size: 48px; margin-bottom: 12px; opacity: .5; }
        .empty-state h3 { font-size: 16px; color: var(--dark-brown); margin-bottom: 6px; }

        @media (max-width: 968px) { .sidebar { transform: translateX(-100%); transition: transform .3s; } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; } .data-table { display: block; overflow-x: auto; } }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><span class="sidebar-logo-icon">📚</span><div><div class="sidebar-title">TESRead</div><div class="sidebar-subtitle">Admin Panel</div></div></div>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><span class="nav-item-icon">📊</span><span>Dashboard</span></a>
            <a href="{{ route('admin.teachers') }}" class="nav-item active"><span class="nav-item-icon">👨‍🏫</span><span>Manage Teachers</span></a>
            <a href="{{ route('admin.students') }}" class="nav-item"><span class="nav-item-icon">👥</span><span>All Students</span></a>
            <a href="{{ route('admin.reports') }}" class="nav-item"><span class="nav-item-icon">📈</span><span>Reports</span></a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button></form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Teacher Profile</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Administrator</div></div>
                <div class="user-avatar-header">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <a href="{{ route('admin.teachers') }}" class="btn-back">← Back to Teachers</a>

            <div class="profile-card">
                <div class="profile-avatar">{{ strtoupper(substr($teacher->name, 0, 1)) }}</div>
                <div class="profile-info">
                    <div class="profile-name">{{ $teacher->name }}</div>
                    <div class="profile-email">📧 {{ $teacher->email }}</div>
                    <div class="profile-meta">
                        <span class="meta-badge badge-teacher">👨‍🏫 Teacher</span>
                        <span class="meta-badge badge-active">✅ Active</span>
                        <span class="meta-badge badge-count">👥 {{ $teacher->students_count }} student{{ $teacher->students_count !== 1 ? 's' : '' }}</span>
                        <span class="meta-badge" style="background:#f5f1eb;color:#6b5d4f;">📅 Joined {{ $teacher->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
                <div class="profile-actions">
                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-edit">✏️ Edit</a>
                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Remove this teacher and all their data?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">🗑 Remove</button>
                    </form>
                </div>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <span class="section-icon">👥</span>
                    <h2 class="section-title">Students ({{ $students->count() }})</h2>
                </div>

                @if($students->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📚</div>
                        <h3>No Students Assigned</h3>
                        <p>This teacher hasn't added any students yet.</p>
                    </div>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Grade</th>
                                <th>Age</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td style="font-weight:600;">{{ $student->name }}</td>
                                    <td>{{ $student->grade_level }}</td>
                                    <td>{{ $student->age ?? '—' }}</td>
                                    <td>
                                        @if($student->status === 'on_track')
                                            <span class="badge-on-track">📈 On Track</span>
                                        @else
                                            <span class="badge-needs-support">⚠️ Needs Support</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script>function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }</script>
</body>
</html>ss