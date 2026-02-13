<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Students - TESRead</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --raw-umber: #863c00;
            --amber-flame: #ffb000;
            --tomato-jam: #c93131;
            --ruby-red: #a4031f;
            --blue: #1600ff;
            --cream: #fef8f0;
            --dark-brown: #2a1810;
            --sidebar-bg: #1a1410;
            --sidebar-hover: #2a1f18;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Work Sans', sans-serif;
            background: #f5f1eb;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f0a08 100%);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0; top: 0;
            z-index: 1000;
            box-shadow: 4px 0 12px rgba(0,0,0,.3);
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .sidebar-logo-icon { font-size: 28px; }

        .sidebar-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--amber-flame), white);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar-subtitle {
            font-size: 11px;
            color: rgba(255,255,255,.6);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            color: rgba(255,255,255,.7);
            text-decoration: none;
            transition: all .3s;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .nav-item:hover { background: var(--sidebar-hover); color: white; border-left-color: var(--amber-flame); }
        .nav-item.active { background: var(--sidebar-hover); color: white; border-left-color: var(--blue); }
        .nav-item-icon { font-size: 20px; width: 24px; text-align: center; }

        .logout-section {
            padding: 20px 24px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .btn-logout {
            width: 100%;
            padding: 12px;
            background: transparent;
            color: rgba(255,255,255,.7);
            border: 2px solid rgba(255,255,255,.2);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all .3s;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-logout:hover { background: var(--ruby-red); color: white; border-color: var(--ruby-red); }

        /* Main */
        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }

        .top-header {
            background: white;
            padding: 20px 32px;
            border-bottom: 2px solid #e5d9c7;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .menu-toggle {
            display: none;
            padding: 8px 16px;
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .user-info-header { display: flex; align-items: center; gap: 12px; }

        .user-avatar {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 16px;
        }

        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--blue); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }

        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* Toolbar */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            max-width: 340px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 10px 16px 10px 40px;
            border: 2px solid #e5d9c7;
            border-radius: 10px;
            font-family: 'Work Sans', sans-serif;
            font-size: 14px;
            background: white;
            outline: none;
            transition: border-color .2s;
        }

        .search-box input:focus { border-color: var(--blue); }

        .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            opacity: .5;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: transform .2s;
            white-space: nowrap;
        }

        .btn-primary:hover { transform: translateY(-2px); }

        /* Students Grid */
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .student-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 2px solid #e5d9c7;
            transition: all .3s;
            position: relative;
            overflow: hidden;
        }

        .student-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
        }

        .student-card.on_track::before { background: linear-gradient(90deg, #28a745, #1e7e34); }
        .student-card.needs_support::before { background: linear-gradient(90deg, var(--tomato-jam), var(--ruby-red)); }

        .student-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(134,60,0,.15); }

        .student-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .student-avatar {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 20px;
            flex-shrink: 0;
        }

        .student-name {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .student-grade {
            font-size: 13px;
            color: #6b5d4f;
            margin-top: 2px;
        }

        .student-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .meta-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-on-track { background: #d4edda; color: #155724; }
        .badge-needs-support { background: #f8d7da; color: #721c24; }
        .badge-age { background: #e8e4ff; color: #3d00b3; }

        .student-notes {
            font-size: 13px;
            color: #6b5d4f;
            margin-bottom: 16px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .student-actions {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            padding: 7px 14px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-view { background: var(--blue); color: white; }
        .btn-view:hover { background: #0d00b3; }
        .btn-edit { background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; }
        .btn-edit:hover { background: #e5d9c7; }
        .btn-delete {
            background: transparent;
            color: var(--ruby-red);
            border: 2px solid #f8d7da;
        }
        .btn-delete:hover { background: #f8d7da; }

        /* Empty State */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 2px solid #e5d9c7;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #8b7d6f;
        }

        .empty-icon { font-size: 64px; margin-bottom: 16px; opacity: .5; }
        .empty-state h3 { font-size: 18px; color: var(--dark-brown); margin-bottom: 8px; }
        .empty-state p { margin-bottom: 20px; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
        }

        @media (max-width: 576px) {
            .content-area { padding: 20px; }
            .top-header { padding: 16px 20px; }
            .page-title { font-size: 22px; }
            .students-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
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
            <a href="{{ route('teacher.dashboard') }}" class="nav-item">
                <span class="nav-item-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('teacher.students.create') }}" class="nav-item">
                <span class="nav-item-icon">➕</span>
                <span>Add Student</span>
            </a>
            <a href="{{ route('teacher.students') }}" class="nav-item active">
                <span class="nav-item-icon">👥</span>
                <span>My Students</span>
            </a>
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item">
                <span class="nav-item-icon">📖</span>
                <span>Reading Sessions</span>
            </a>
            <a href="{{ route('teacher.reports') }}" class="nav-item">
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

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">My Students</h1>
            <div class="user-info-header">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Teacher</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <div class="toolbar">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" placeholder="Search students..." oninput="filterStudents()">
                </div>
                <a href="{{ route('teacher.students.create') }}" class="btn-primary">
                    <span>➕</span> Add Student
                </a>
            </div>

            @if($students->isEmpty())
                <div class="section-card">
                    <div class="empty-state">
                        <div class="empty-icon">🎓</div>
                        <h3>No Students Yet</h3>
                        <p>Add your first student to start tracking their reading progress.</p>
                        <a href="{{ route('teacher.students.create') }}" class="btn-primary">Add Your First Student</a>
                    </div>
                </div>
            @else
                <div class="students-grid" id="studentsGrid">
                    @foreach($students as $student)
                        <div class="student-card {{ $student->status }}" data-name="{{ strtolower($student->name) }}">
                            <div class="student-card-header">
                                <div class="student-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                                <div>
                                    <div class="student-name">{{ $student->name }}</div>
                                    <div class="student-grade">{{ $student->grade_level }}</div>
                                </div>
                            </div>

                            <div class="student-meta">
                                @if($student->status === 'on_track')
                                    <span class="meta-badge badge-on-track">📈 On Track</span>
                                @else
                                    <span class="meta-badge badge-needs-support">⚠️ Needs Support</span>
                                @endif

                                @if($student->age)
                                    <span class="meta-badge badge-age">Age {{ $student->age }}</span>
                                @endif
                            </div>

                            @if($student->notes)
                                <div class="student-notes">{{ $student->notes }}</div>
                            @endif

                            <div class="student-actions">
                                <a href="{{ route('teacher.students.show', $student) }}" class="btn-sm btn-view">👁 View</a>
                                <a href="{{ route('teacher.students.edit', $student) }}" class="btn-sm btn-edit">✏️ Edit</a>
                                <form method="POST" action="{{ route('teacher.students.destroy', $student) }}" onsubmit="return confirm('Remove this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete">🗑</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function filterStudents() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('.student-card').forEach(card => {
                card.style.display = card.dataset.name.includes(query) ? '' : 'none';
            });
        }
    </script>
</body>
</html>