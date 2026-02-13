<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->name }} - TESRead</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --raw-umber: #863c00; --amber-flame: #ffb000; --tomato-jam: #c93131;
            --ruby-red: #a4031f; --blue: #1600ff; --cream: #fef8f0;
            --dark-brown: #2a1810; --sidebar-bg: #1a1410; --sidebar-hover: #2a1f18;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Work Sans', sans-serif; background: #f5f1eb; display: flex; min-height: 100vh; }

        .sidebar { width: 260px; background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0f0a08 100%); color: white; display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 1000; box-shadow: 4px 0 12px rgba(0,0,0,.3); }
        .sidebar-header { padding: 28px 24px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .sidebar-logo-icon { font-size: 28px; }
        .sidebar-title { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 900; background: linear-gradient(135deg, var(--amber-flame), white); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .sidebar-subtitle { font-size: 11px; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: 1px; }
        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 14px 24px; color: rgba(255,255,255,.7); text-decoration: none; transition: all .3s; font-size: 14px; font-weight: 500; cursor: pointer; border-left: 3px solid transparent; }
        .nav-item:hover { background: var(--sidebar-hover); color: white; border-left-color: var(--amber-flame); }
        .nav-item.active { background: var(--sidebar-hover); color: white; border-left-color: var(--blue); }
        .nav-item-icon { font-size: 20px; width: 24px; text-align: center; }
        .logout-section { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,.1); }
        .btn-logout { width: 100%; padding: 12px; background: transparent; color: rgba(255,255,255,.7); border: 2px solid rgba(255,255,255,.2); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all .3s; font-size: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-logout:hover { background: var(--ruby-red); color: white; border-color: var(--ruby-red); }

        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }
        .top-header { background: white; padding: 20px 32px; border-bottom: 2px solid #e5d9c7; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .menu-toggle { display: none; padding: 8px 16px; background: var(--blue); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--dark-brown); }
        .user-info-header { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--blue); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        .alert { padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 2px solid #e5d9c7;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 24px;
            flex-wrap: wrap;
        }

        .profile-avatar {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 900; font-size: 32px;
            flex-shrink: 0;
        }

        .profile-info { flex: 1; min-width: 200px; }

        .profile-name {
            font-family: 'Playfair Display', serif;
            font-size: 26px; font-weight: 700;
            color: var(--dark-brown);
            margin-bottom: 6px;
        }

        .profile-meta {
            display: flex; gap: 10px; flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .meta-badge { padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }
        .badge-on-track { background: #d4edda; color: #155724; }
        .badge-needs-support { background: #f8d7da; color: #721c24; }
        .badge-grade { background: #e8e4ff; color: #3d00b3; }
        .badge-age { background: #fff3cd; color: #856404; }

        .profile-notes { font-size: 14px; color: #6b5d4f; line-height: 1.6; }

        .profile-actions { display: flex; gap: 10px; align-items: center; }

        .btn-edit {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown);
            border: 2px solid #e5d9c7; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 14px;
            transition: all .2s;
        }
        .btn-edit:hover { background: #e5d9c7; }

        .btn-add-session {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #28a745, #1e7e34);
            color: white; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 14px;
            transition: transform .2s;
        }
        .btn-add-session:hover { transform: translateY(-2px); }

        /* Sessions */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 2px solid #e5d9c7;
            margin-bottom: 24px;
        }

        .section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
        }

        .section-title-wrap { display: flex; align-items: center; gap: 10px; }
        .section-icon { font-size: 22px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: var(--dark-brown); }

        .sessions-table { width: 100%; border-collapse: collapse; }
        .sessions-table th {
            text-align: left; padding: 10px 14px;
            font-size: 12px; font-weight: 600;
            color: #6b5d4f; text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 2px solid #f5f1eb;
        }
        .sessions-table td { padding: 14px; border-bottom: 1px solid #f5f1eb; font-size: 14px; color: var(--dark-brown); }
        .sessions-table tr:last-child td { border-bottom: none; }
        .sessions-table tr:hover td { background: #fef8f0; }

        .score-badge {
            display: inline-block;
            padding: 3px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 700;
        }
        .score-high { background: #d4edda; color: #155724; }
        .score-mid { background: #fff3cd; color: #856404; }
        .score-low { background: #f8d7da; color: #721c24; }

        .empty-state { text-align: center; padding: 40px 20px; color: #8b7d6f; }
        .empty-icon { font-size: 48px; margin-bottom: 12px; opacity: .5; }
        .empty-state h3 { font-size: 16px; color: var(--dark-brown); margin-bottom: 6px; }

        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown);
            border: 2px solid #e5d9c7; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 14px;
            transition: all .2s; margin-bottom: 20px;
        }
        .btn-back:hover { background: #e5d9c7; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .sessions-table { display: block; overflow-x: auto; }
        }
        @media (max-width: 576px) {
            .content-area { padding: 20px; }
            .top-header { padding: 16px 20px; }
            .page-title { font-size: 22px; }
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <span class="sidebar-logo-icon">📚</span>
                <div><div class="sidebar-title">TESRead</div><div class="sidebar-subtitle">Teacher Portal</div></div>
            </div>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('teacher.dashboard') }}" class="nav-item"><span class="nav-item-icon">📊</span><span>Dashboard</span></a>
            <a href="{{ route('teacher.students.create') }}" class="nav-item"><span class="nav-item-icon">➕</span><span>Add Student</span></a>
            <a href="{{ route('teacher.students') }}" class="nav-item active"><span class="nav-item-icon">👥</span><span>My Students</span></a>
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item"><span class="nav-item-icon">📖</span><span>Reading Sessions</span></a>
            <a href="{{ route('teacher.reports') }}" class="nav-item"><span class="nav-item-icon">📈</span><span>Reports</span></a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Student Profile</h1>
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

            <a href="{{ route('teacher.students') }}" class="btn-back">← Back to Students</a>

            <!-- Profile Card -->
            <div class="profile-card">
                <div class="profile-avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                <div class="profile-info">
                    <div class="profile-name">{{ $student->name }}</div>
                    <div class="profile-meta">
                        <span class="meta-badge badge-grade">📚 {{ $student->grade_level }}</span>
                        @if($student->age)
                            <span class="meta-badge badge-age">🎂 Age {{ $student->age }}</span>
                        @endif
                        @if($student->status === 'on_track')
                            <span class="meta-badge badge-on-track">📈 On Track</span>
                        @else
                            <span class="meta-badge badge-needs-support">⚠️ Needs Support</span>
                        @endif
                    </div>
                    @if($student->notes)
                        <div class="profile-notes">{{ $student->notes }}</div>
                    @endif
                </div>
                <div class="profile-actions">
                    <a href="{{ route('teacher.students.edit', $student) }}" class="btn-edit">✏️ Edit</a>
                    <a href="{{ route('teacher.reading-sessions.create') }}?student_id={{ $student->id }}" class="btn-add-session">📖 Add Session</a>
                </div>
            </div>

            <!-- Sessions -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title-wrap">
                        <span class="section-icon">📖</span>
                        <h2 class="section-title">Reading Sessions</h2>
                    </div>
                </div>

                @if($sessions->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📖</div>
                        <h3>No Sessions Yet</h3>
                        <p>Record the first reading session for {{ $student->name }}.</p>
                    </div>
                @else
                    <table class="sessions-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Book</th>
                                <th>Pages</th>
                                <th>Duration</th>
                                <th>Comprehension</th>
                                <th>Fluency</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($session->session_date)->format('M d, Y') }}</td>
                                    <td>{{ $session->book_title }}</td>
                                    <td>{{ $session->pages_read }}</td>
                                    <td>{{ $session->duration_minutes }} min</td>
                                    <td>
                                        <span class="score-badge {{ $session->comprehension >= 8 ? 'score-high' : ($session->comprehension >= 5 ? 'score-mid' : 'score-low') }}">
                                            {{ $session->comprehension }}/10
                                        </span>
                                    </td>
                                    <td>
                                        <span class="score-badge {{ $session->fluency >= 8 ? 'score-high' : ($session->fluency >= 5 ? 'score-mid' : 'score-low') }}">
                                            {{ $session->fluency }}/10
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>