<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $class->name }} - TESRead Admin</title>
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
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--ruby-red); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all .2s; margin-bottom: 24px; }
        .btn-back:hover { background: #e5d9c7; }

        .detail-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }

        /* Class header */
        .class-header-card {
            background: linear-gradient(135deg, var(--ruby-red), #7a0217);
            border-radius: 16px;
            padding: 28px;
            color: white;
            margin-bottom: 24px;
        }
        .class-header-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; }
        .class-header-name { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 900; }
        .class-header-grade { background: rgba(255,255,255,.2); padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .class-header-meta { display: flex; gap: 16px; flex-wrap: wrap; }
        .class-header-meta-item { display: flex; align-items: center; gap: 6px; font-size: 14px; opacity: .9; }
        .class-header-actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn-header-edit { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; background: rgba(255,255,255,.2); color: white; border: 2px solid rgba(255,255,255,.3); border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all .2s; cursor: pointer; }
        .btn-header-edit:hover { background: rgba(255,255,255,.35); }
        .btn-header-delete { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; background: rgba(0,0,0,.2); color: white; border: 2px solid rgba(255,255,255,.2); border-radius: 8px; font-weight: 600; font-size: 13px; transition: all .2s; cursor: pointer; }
        .btn-header-delete:hover { background: rgba(0,0,0,.4); }

        /* Section cards */
        .section-card { background: white; border-radius: 16px; padding: 24px; border: 2px solid #e5d9c7; margin-bottom: 24px; }
        .section-header { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; }
        .section-icon { font-size: 20px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 18px; font-weight: 700; color: var(--dark-brown); }

        /* Teacher reassign */
        .current-teacher { display: flex; align-items: center; gap: 14px; padding: 14px; background: #f5f1eb; border-radius: 10px; margin-bottom: 16px; }
        .teacher-avatar-lg { width: 48px; height: 48px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 18px; flex-shrink: 0; }
        .current-teacher-info h4 { font-weight: 700; font-size: 15px; color: var(--dark-brown); }
        .current-teacher-info p { font-size: 12px; color: #8b7d6f; margin-top: 2px; }
        .no-teacher-box { padding: 14px; background: #fff3cd; border-radius: 10px; font-size: 14px; color: #856404; margin-bottom: 16px; }

        .reassign-label { font-size: 12px; font-weight: 700; color: #6b5d4f; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; }
        .reassign-row { display: flex; gap: 8px; }
        .reassign-select { flex: 1; padding: 10px 12px; border: 2px solid #e5d9c7; border-radius: 8px; font-family: 'Work Sans', sans-serif; font-size: 13px; color: var(--dark-brown); outline: none; transition: border-color .2s; }
        .reassign-select:focus { border-color: var(--ruby-red); }
        .btn-assign { padding: 10px 16px; background: linear-gradient(135deg, var(--ruby-red), #7a0217); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; transition: transform .2s; white-space: nowrap; }
        .btn-assign:hover { transform: translateY(-1px); }

        /* Students table */
        .students-table { width: 100%; border-collapse: collapse; }
        .students-table th { text-align: left; padding: 9px 12px; font-size: 12px; font-weight: 700; color: #6b5d4f; text-transform: uppercase; letter-spacing: .5px; border-bottom: 2px solid #f5f1eb; }
        .students-table td { padding: 12px; border-bottom: 1px solid #f5f1eb; font-size: 14px; color: var(--dark-brown); }
        .students-table tr:last-child td { border-bottom: none; }
        .students-table tr:hover td { background: #faf8f5; }

        .student-cell { display: flex; align-items: center; gap: 10px; }
        .student-av { width: 32px; height: 32px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 12px; flex-shrink: 0; }

        .badge-on-track { background: #d4edda; color: #155724; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-needs-support { background: #f8d7da; color: #721c24; padding: 3px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }

        .empty-state { text-align: center; padding: 32px 20px; color: #8b7d6f; }
        .empty-icon { font-size: 40px; margin-bottom: 10px; opacity: .5; }

        @media (max-width: 1100px) { .detail-layout { grid-template-columns: 1fr; } }
        @media (max-width: 968px) { .sidebar { transform: translateX(-100%); transition: transform .3s; } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; } .students-table { display: block; overflow-x: auto; } }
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
            <a href="{{ route('admin.teachers') }}" class="nav-item"><span class="nav-item-icon">👨‍🏫</span><span>Manage Teachers</span></a>
            <a href="{{ route('admin.students') }}" class="nav-item"><span class="nav-item-icon">👥</span><span>All Students</span></a>
            <a href="{{ route('admin.classes') }}" class="nav-item active"><span class="nav-item-icon">🏫</span><span>Assign Classes</span></a>
            <a href="{{ route('admin.reports') }}" class="nav-item"><span class="nav-item-icon">📈</span><span>Reports</span></a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button></form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Class Detail</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Administrator</div></div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <a href="{{ route('admin.classes') }}" class="btn-back">← Back to Classes</a>

            <!-- Class Header -->
            <div class="class-header-card">
                <div class="class-header-top">
                    <div>
                        <div class="class-header-name">{{ $class->name }}</div>
                        @if($class->description)
                            <div style="font-size:14px;opacity:.8;margin-top:4px;">{{ $class->description }}</div>
                        @endif
                    </div>
                    <span class="class-header-grade">{{ $class->grade_level }}</span>
                </div>
                <div class="class-header-meta">
                    @if($class->school_year)
                        <div class="class-header-meta-item">📅 S.Y. {{ $class->school_year }}</div>
                    @endif
                    <div class="class-header-meta-item">👥 {{ $class->students->count() }} student{{ $class->students->count() !== 1 ? 's' : '' }}</div>
                </div>
                <div class="class-header-actions">
                    <a href="{{ route('admin.classes.edit', $class) }}" class="btn-header-edit">✏️ Edit Class</a>
                    <form method="POST" action="{{ route('admin.classes.destroy', $class) }}" onsubmit="return confirm('Delete this class?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-header-delete">🗑 Delete</button>
                    </form>
                </div>
            </div>

            <div class="detail-layout">
                <!-- Left: Students -->
                <div class="section-card">
                    <div class="section-header">
                        <span class="section-icon">👥</span>
                        <h2 class="section-title">Students in this Class ({{ $class->students->count() }})</h2>
                    </div>

                    @if($class->students->isEmpty())
                        <div class="empty-state">
                            <div class="empty-icon">👥</div>
                            <p>No students enrolled. Edit the class to add students.</p>
                        </div>
                    @else
                        <table class="students-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Grade</th>
                                    <th>Age</th>
                                    <th>Status</th>
                                    <th>Sessions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($class->students as $student)
                                    <tr>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-av">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                                                <span style="font-weight:600;">{{ $student->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $student->grade_level }}</td>
                                        <td>{{ $student->age ?? '—' }}</td>
                                        <td>
                                            @if($student->status === 'on_track')
                                                <span class="badge-on-track">📈 On Track</span>
                                            @else
                                                <span class="badge-needs-support">⚠️ Needs Support</span>
                                            @endif
                                        </td>
                                        <td>{{ $student->readingSessions->count() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

                <!-- Right: Teacher assignment -->
                <div>
                    <div class="section-card">
                        <div class="section-header">
                            <span class="section-icon">👨‍🏫</span>
                            <h2 class="section-title">Assigned Teacher</h2>
                        </div>

                        @if($class->teacher)
                            <div class="current-teacher">
                                <div class="teacher-avatar-lg">{{ strtoupper(substr($class->teacher->name, 0, 1)) }}</div>
                                <div class="current-teacher-info">
                                    <h4>{{ $class->teacher->name }}</h4>
                                    <p>{{ $class->teacher->email }}</p>
                                </div>
                            </div>
                        @else
                            <div class="no-teacher-box">⚠️ No teacher assigned to this class yet.</div>
                        @endif

                        <!-- Quick reassign form -->
                        <div class="reassign-label">{{ $class->teacher ? 'Reassign Teacher' : 'Assign a Teacher' }}</div>
                        <form method="POST" action="{{ route('admin.classes.assign-teacher', $class) }}">
                            @csrf @method('PATCH')
                            <div class="reassign-row">
                                <select name="teacher_id" class="reassign-select">
                                    <option value="">— Remove teacher —</option>
                                    @foreach(\App\Models\User::where('role','teacher')->orderBy('name')->get() as $teacher)
                                        <option value="{{ $teacher->id }}" {{ $class->teacher_id == $teacher->id ? 'selected' : '' }}>
                                            {{ $teacher->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-assign">Assign</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }</script>
</body>
</html>