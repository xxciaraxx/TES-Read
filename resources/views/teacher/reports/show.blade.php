<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }} - TESRead</title>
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

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all .2s; margin-bottom: 24px; }
        .btn-back:hover { background: #e5d9c7; }

        /* Report Document */
        .report-doc {
            background: white;
            border-radius: 16px;
            border: 2px solid #e5d9c7;
            overflow: hidden;
            max-width: 760px;
        }

        .report-header {
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            color: white;
            padding: 32px;
        }

        .report-header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .report-logo { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 900; opacity: .9; }

        .report-date { font-size: 13px; opacity: .8; }

        .report-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .report-student-info { display: flex; gap: 16px; flex-wrap: wrap; }

        .info-pill {
            background: rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .report-body { padding: 32px; }

        .report-section { margin-bottom: 28px; }

        .report-section:last-child { margin-bottom: 0; }

        .section-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #6b5d4f;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .section-label::after {
            content: '';
            flex: 1;
            height: 2px;
            background: #f5f1eb;
        }

        .section-text {
            font-size: 15px;
            color: var(--dark-brown);
            line-height: 1.7;
            white-space: pre-line;
        }

        .report-actions {
            padding: 20px 32px;
            border-top: 2px solid #f5f1eb;
            display: flex;
            gap: 10px;
        }

        .btn-print { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; }
        .btn-print:hover { background: #e5d9c7; }
        .btn-delete { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: transparent; color: var(--ruby-red); border: 2px solid #f8d7da; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; }
        .btn-delete:hover { background: #f8d7da; }

        @media print {
            .sidebar, .top-header, .btn-back, .report-actions { display: none !important; }
            .main-content { margin-left: 0; }
            .content-area { padding: 0; }
            .report-doc { border: none; border-radius: 0; max-width: 100%; }
        }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
        }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } .report-body, .report-header { padding: 20px; } }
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
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item"><span class="nav-item-icon">📖</span><span>Reading Sessions</span></a>
            <a href="{{ route('teacher.reports') }}" class="nav-item active"><span class="nav-item-icon">📈</span><span>Reports</span></a>
        </nav>
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-logout"><span>🚪</span><span>Logout</span></button></form>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">View Report</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Teacher</div></div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <a href="{{ route('teacher.reports') }}" class="btn-back">← Back to Reports</a>

            <div class="report-doc">
                <!-- Header -->
                <div class="report-header">
                    <div class="report-header-top">
                        <div class="report-logo">📚 TESRead</div>
                        <div class="report-date">Created: {{ $report->created_at->format('F d, Y') }}</div>
                    </div>
                    <div class="report-title">{{ $report->title }}</div>
                    <div class="report-student-info">
                        <span class="info-pill">👤 {{ $report->student->name }}</span>
                        <span class="info-pill">📚 {{ $report->student->grade_level }}</span>
                        <span class="info-pill">📅 {{ $report->period }}</span>
                        <span class="info-pill">✍️ {{ Auth::user()->name }}</span>
                    </div>
                </div>

                <!-- Body -->
                <div class="report-body">
                    <div class="report-section">
                        <div class="section-label">📋 Overall Summary</div>
                        <div class="section-text">{{ $report->summary }}</div>
                    </div>

                    @if($report->strengths)
                        <div class="report-section">
                            <div class="section-label">⭐ Strengths</div>
                            <div class="section-text">{{ $report->strengths }}</div>
                        </div>
                    @endif

                    @if($report->areas)
                        <div class="report-section">
                            <div class="section-label">🎯 Areas for Improvement</div>
                            <div class="section-text">{{ $report->areas }}</div>
                        </div>
                    @endif

                    @if($report->goals)
                        <div class="report-section">
                            <div class="section-label">🚀 Goals for Next Period</div>
                            <div class="section-text">{{ $report->goals }}</div>
                        </div>
                    @endif
                </div>

                <div class="report-actions">
                    <button onclick="window.print()" class="btn-print">🖨️ Print</button>
                    <form method="POST" action="{{ route('teacher.reports.destroy', $report) }}" onsubmit="return confirm('Permanently delete this report?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete">🗑 Delete Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }</script>
</body>
</html>