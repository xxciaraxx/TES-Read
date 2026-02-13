<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading Sessions - TESRead</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --amber-flame: #ffb000; --tomato-jam: #c93131; --ruby-red: #a4031f; --blue: #1600ff; --dark-brown: #2a1810; --sidebar-bg: #1a1410; --sidebar-hover: #2a1f18; }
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

        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap; }

        .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; background: linear-gradient(135deg, var(--blue), #0d00b3); color: white; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: transform .2s; white-space: nowrap; }
        .btn-primary:hover { transform: translateY(-2px); }

        .section-card { background: white; border-radius: 16px; padding: 28px; border: 2px solid #e5d9c7; margin-bottom: 24px; }
        .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
        .section-icon { font-size: 22px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: var(--dark-brown); }

        .sessions-table { width: 100%; border-collapse: collapse; }
        .sessions-table th { text-align: left; padding: 10px 14px; font-size: 12px; font-weight: 600; color: #6b5d4f; text-transform: uppercase; letter-spacing: .5px; border-bottom: 2px solid #f5f1eb; }
        .sessions-table td { padding: 14px; border-bottom: 1px solid #f5f1eb; font-size: 14px; color: var(--dark-brown); vertical-align: middle; }
        .sessions-table tr:last-child td { border-bottom: none; }
        .sessions-table tr:hover td { background: #fef8f0; }

        .score-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .score-high { background: #d4edda; color: #155724; }
        .score-mid { background: #fff3cd; color: #856404; }
        .score-low { background: #f8d7da; color: #721c24; }

        .student-link { color: var(--blue); text-decoration: none; font-weight: 600; }
        .student-link:hover { text-decoration: underline; }

        .btn-del { background: transparent; color: var(--ruby-red); border: 2px solid #f8d7da; border-radius: 7px; padding: 5px 10px; cursor: pointer; font-size: 13px; transition: all .2s; }
        .btn-del:hover { background: #f8d7da; }

        .empty-state { text-align: center; padding: 60px 20px; color: #8b7d6f; }
        .empty-icon { font-size: 64px; margin-bottom: 16px; opacity: .5; }
        .empty-state h3 { font-size: 18px; color: var(--dark-brown); margin-bottom: 8px; }
        .empty-state p { margin-bottom: 20px; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .sessions-table { display: block; overflow-x: auto; }
        }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><span class="sidebar-logo-icon">📚</span><div><div class="sidebar-title">TESRead</div><div class="sidebar-subtitle">Teacher Portal</div></div></div>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('teacher.dashboard') }}" class="nav-item"><span class="nav-item-icon">📊</span><span>Dashboard</span></a>
            <a href="{{ route('teacher.students.create') }}" class="nav-item"><span class="nav-item-icon">➕</span><span>Add Student</span></a>
            <a href="{{ route('teacher.students') }}" class="nav-item"><span class="nav-item-icon">👥</span><span>My Students</span></a>
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item active"><span class="nav-item-icon">📖</span><span>Reading Sessions</span></a>
            <a href="{{ route('teacher.reports') }}" class="nav-item"><span class="nav-item-icon">📈</span><span>Reports</span></a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button></form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Reading Sessions</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Teacher</div></div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <div class="toolbar">
                <span style="font-size:14px;color:#6b5d4f;">{{ $sessions->count() }} session{{ $sessions->count() !== 1 ? 's' : '' }} recorded</span>
                <a href="{{ route('teacher.reading-sessions.create') }}" class="btn-primary">
                    <span>➕</span> New Session
                </a>
            </div>

            <div class="section-card">
                <div class="section-header">
                    <span class="section-icon">📖</span>
                    <h2 class="section-title">All Reading Sessions</h2>
                </div>

                @if($sessions->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📖</div>
                        <h3>No Sessions Recorded</h3>
                        <p>Start logging reading sessions for your students.</p>
                        <a href="{{ route('teacher.reading-sessions.create') }}" class="btn-primary">Record First Session</a>
                    </div>
                @else
                    <table class="sessions-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Book</th>
                                <th>Pages</th>
                                <th>Duration</th>
                                <th>Comprehension</th>
                                <th>Fluency</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sessions as $session)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($session->session_date)->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('teacher.students.show', $session->student) }}" class="student-link">
                                            {{ $session->student->name }}
                                        </a>
                                    </td>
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
                                    <td>
                                        <form method="POST" action="{{ route('teacher.reading-sessions.destroy', $session) }}" onsubmit="return confirm('Delete this session?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-del">🗑</button>
                                        </form>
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
</html>