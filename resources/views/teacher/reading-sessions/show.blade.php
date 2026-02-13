<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reading Session - TESRead</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --amber-flame: #ffb000;
            --tomato-jam: #c93131;
            --ruby-red: #a4031f;
            --blue: #1600ff;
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

        .sidebar-header { padding: 28px 24px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 8px; }
        .sidebar-logo-icon { font-size: 28px; }
        .sidebar-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px; font-weight: 900;
            background: linear-gradient(135deg, var(--amber-flame), white);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }
        .sidebar-subtitle { font-size: 11px; color: rgba(255,255,255,.6); text-transform: uppercase; letter-spacing: 1px; }
        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 24px; color: rgba(255,255,255,.7);
            text-decoration: none; transition: all .3s;
            font-size: 14px; font-weight: 500;
            border-left: 3px solid transparent;
        }
        .nav-item:hover { background: var(--sidebar-hover); color: white; border-left-color: var(--amber-flame); }
        .nav-item.active { background: var(--sidebar-hover); color: white; border-left-color: var(--blue); }
        .nav-item-icon { font-size: 20px; width: 24px; text-align: center; }
        .logout-section { padding: 20px 24px; border-top: 1px solid rgba(255,255,255,.1); }
        .btn-logout {
            width: 100%; padding: 12px; background: transparent;
            color: rgba(255,255,255,.7); border: 2px solid rgba(255,255,255,.2);
            border-radius: 8px; font-weight: 600; cursor: pointer;
            transition: all .3s; font-size: 14px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-logout:hover { background: var(--ruby-red); color: white; border-color: var(--ruby-red); }

        /* Main */
        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }
        .top-header {
            background: white; padding: 20px 32px;
            border-bottom: 2px solid #e5d9c7;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .menu-toggle { display: none; padding: 8px 16px; background: var(--blue); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--dark-brown); }
        .user-info-header { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--blue); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        /* Back button */
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown);
            border: 2px solid #e5d9c7; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 14px;
            transition: all .2s; margin-bottom: 24px;
        }
        .btn-back:hover { background: #e5d9c7; }

        /* Session card */
        .session-doc {
            background: white;
            border-radius: 16px;
            border: 2px solid #e5d9c7;
            overflow: hidden;
            max-width: 700px;
        }

        .session-header {
            background: linear-gradient(135deg, #1a6e2e, #28a745);
            color: white;
            padding: 28px 32px;
        }

        .session-header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .session-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: .8;
        }

        .session-date-badge {
            background: rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .session-book-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .session-student-info {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .info-pill {
            background: rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Score cards */
        .scores-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 16px;
            padding: 24px 32px;
            border-bottom: 2px solid #f5f1eb;
        }

        .score-card {
            background: #f5f1eb;
            border-radius: 12px;
            padding: 18px;
            text-align: center;
        }

        .score-card-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b5d4f;
            margin-bottom: 8px;
        }

        .score-card-value {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 4px;
        }

        .score-card-value.high { color: #1e7e34; }
        .score-card-value.mid  { color: #856404; }
        .score-card-value.low  { color: var(--ruby-red); }

        .score-card-max {
            font-size: 12px;
            color: #8b7d6f;
        }

        .score-bar {
            height: 6px;
            background: #e5d9c7;
            border-radius: 3px;
            margin-top: 10px;
            overflow: hidden;
        }

        .score-bar-fill {
            height: 100%;
            border-radius: 3px;
            transition: width .4s ease;
        }

        .score-bar-fill.high { background: #28a745; }
        .score-bar-fill.mid  { background: #ffc107; }
        .score-bar-fill.low  { background: var(--ruby-red); }

        /* Body */
        .session-body {
            padding: 24px 32px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .detail-item {
            background: #f5f1eb;
            border-radius: 10px;
            padding: 16px;
        }

        .detail-item-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b5d4f;
            margin-bottom: 6px;
        }

        .detail-item-value {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .detail-item-unit {
            font-size: 13px;
            color: #6b5d4f;
            font-weight: 400;
            margin-left: 4px;
        }

        .notes-section {
            margin-top: 4px;
        }

        .notes-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6b5d4f;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .notes-label::after {
            content: '';
            flex: 1;
            height: 2px;
            background: #f5f1eb;
        }

        .notes-text {
            font-size: 14px;
            color: var(--dark-brown);
            line-height: 1.7;
            background: #f5f1eb;
            border-radius: 10px;
            padding: 16px;
            white-space: pre-line;
        }

        .no-notes {
            font-size: 14px;
            color: #8b7d6f;
            font-style: italic;
            padding: 16px;
            background: #f5f1eb;
            border-radius: 10px;
        }

        /* Actions */
        .session-actions {
            padding: 20px 32px;
            border-top: 2px solid #f5f1eb;
            display: flex;
            gap: 10px;
        }

        .btn-student {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            color: white; border-radius: 8px;
            text-decoration: none; font-weight: 600; font-size: 14px;
            transition: transform .2s;
        }
        .btn-student:hover { transform: translateY(-2px); }

        .btn-delete {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: transparent;
            color: var(--ruby-red); border: 2px solid #f8d7da;
            border-radius: 8px; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: all .2s;
        }
        .btn-delete:hover { background: #f8d7da; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .detail-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 576px) {
            .content-area { padding: 20px; }
            .top-header { padding: 16px 20px; }
            .page-title { font-size: 22px; }
            .session-header, .session-body, .scores-row, .session-actions { padding-left: 20px; padding-right: 20px; }
            .session-book-title { font-size: 20px; }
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
                <span class="nav-item-icon">📊</span><span>Dashboard</span>
            </a>
            <a href="{{ route('teacher.students.create') }}" class="nav-item">
                <span class="nav-item-icon">➕</span><span>Add Student</span>
            </a>
            <a href="{{ route('teacher.students') }}" class="nav-item">
                <span class="nav-item-icon">👥</span><span>My Students</span>
            </a>
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item active">
                <span class="nav-item-icon">📖</span><span>Reading Sessions</span>
            </a>
            <a href="{{ route('teacher.reports') }}" class="nav-item">
                <span class="nav-item-icon">📈</span><span>Reports</span>
            </a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Reading Session</h1>
            <div class="user-info-header">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Teacher</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <a href="{{ route('teacher.reading-sessions') }}" class="btn-back">← Back to Sessions</a>

            <div class="session-doc">
                <!-- Header -->
                <div class="session-header">
                    <div class="session-header-top">
                        <div class="session-label">📖 Reading Session</div>
                        <div class="session-date-badge">
                            📅 {{ \Carbon\Carbon::parse($session->session_date)->format('F d, Y') }}
                        </div>
                    </div>
                    <div class="session-book-title">{{ $session->book_title }}</div>
                    <div class="session-student-info">
                        <span class="info-pill">👤 {{ $session->student->name }}</span>
                        <span class="info-pill">📚 {{ $session->student->grade_level }}</span>
                    </div>
                </div>

                <!-- Scores -->
                @php
                    $compLevel = $session->comprehension >= 8 ? 'high' : ($session->comprehension >= 5 ? 'mid' : 'low');
                    $fluLevel  = $session->fluency >= 8 ? 'high' : ($session->fluency >= 5 ? 'mid' : 'low');
                @endphp

                <div class="scores-row">
                    <div class="score-card">
                        <div class="score-card-label">🧠 Comprehension</div>
                        <div class="score-card-value {{ $compLevel }}">{{ $session->comprehension }}</div>
                        <div class="score-card-max">out of 10</div>
                        <div class="score-bar">
                            <div class="score-bar-fill {{ $compLevel }}" style="width: {{ $session->comprehension * 10 }}%"></div>
                        </div>
                    </div>

                    <div class="score-card">
                        <div class="score-card-label">🗣 Fluency</div>
                        <div class="score-card-value {{ $fluLevel }}">{{ $session->fluency }}</div>
                        <div class="score-card-max">out of 10</div>
                        <div class="score-bar">
                            <div class="score-bar-fill {{ $fluLevel }}" style="width: {{ $session->fluency * 10 }}%"></div>
                        </div>
                    </div>

                    <div class="score-card">
                        <div class="score-card-label">📄 Pages Read</div>
                        <div class="score-card-value high">{{ $session->pages_read }}</div>
                        <div class="score-card-max">pages</div>
                    </div>

                    <div class="score-card">
                        <div class="score-card-label">⏱ Duration</div>
                        <div class="score-card-value high">{{ $session->duration_minutes }}</div>
                        <div class="score-card-max">minutes</div>
                    </div>
                </div>

                <!-- Body -->
                <div class="session-body">
                    <div class="detail-row">
                        <div class="detail-item">
                            <div class="detail-item-label">👤 Student</div>
                            <div class="detail-item-value" style="font-size:16px;">{{ $session->student->name }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-item-label">📚 Grade Level</div>
                            <div class="detail-item-value" style="font-size:16px;">{{ $session->student->grade_level }}</div>
                        </div>
                    </div>

                    <div class="notes-section">
                        <div class="notes-label">📝 Session Notes</div>
                        @if($session->notes)
                            <div class="notes-text">{{ $session->notes }}</div>
                        @else
                            <div class="no-notes">No notes recorded for this session.</div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="session-actions">
                    <a href="{{ route('teacher.students.show', $session->student) }}" class="btn-student">
                        👤 View Student Profile
                    </a>
                    <form method="POST" action="{{ route('teacher.reading-sessions.destroy', $session) }}"
                          onsubmit="return confirm('Delete this reading session?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">🗑 Delete Session</button>
                    </form>
                </div>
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