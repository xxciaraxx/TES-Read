<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - TESRead</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.3);
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .sidebar-logo-icon {
            font-size: 28px;
        }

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
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-left: 2px;
        }

        .nav-menu {
            flex: 1;
            padding: 20px 0;
            overflow-y: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border-left: 3px solid transparent;
        }

        .nav-item:hover {
            background: var(--sidebar-hover);
            color: white;
            border-left-color: var(--amber-flame);
        }

        .nav-item.active {
            background: var(--sidebar-hover);
            color: white;
            border-left-color: var(--blue);
        }

        .nav-item-icon {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .logout-section {
            padding: 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-logout {
            width: 100%;
            padding: 12px;
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: var(--ruby-red);
            color: white;
            border-color: var(--ruby-red);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }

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

        .user-info-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 16px;
        }

        .user-details {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark-brown);
        }

        .user-role {
            font-size: 12px;
            color: var(--blue);
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .content-area {
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            border: 2px solid #e5d9c7;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            display: block;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue), var(--amber-flame));
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(134, 60, 0, 0.15);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-title {
            font-size: 13px;
            font-weight: 600;
            color: #6b5d4f;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.students { background: linear-gradient(135deg, var(--blue), #0d00b3); }
        .stat-icon.progress { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .stat-icon.struggling { background: linear-gradient(135deg, var(--tomato-jam), #a02626); }
        .stat-icon.reports { background: linear-gradient(135deg, var(--amber-flame), #d99400); }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 900;
            color: var(--dark-brown);
        }

        /* Section Card */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 28px;
            border: 2px solid #e5d9c7;
            margin-bottom: 24px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .section-icon {
            font-size: 24px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #8b7d6f;
        }

        .empty-icon {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 18px;
            color: var(--dark-brown);
            margin-bottom: 8px;
        }

        .empty-state p {
            margin-bottom: 20px;
        }

        .btn-primary {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        /* Tips Card */
        .tips-card {
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            border-radius: 16px;
            padding: 28px;
            color: white;
        }

        .tips-card .section-title {
            color: white;
        }

        .tips-list {
            list-style: none;
        }

        .tip-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            gap: 12px;
        }

        .tip-item:last-child {
            border-bottom: none;
        }

        .tip-icon {
            font-size: 20px;
            flex-shrink: 0;
        }

        @media (max-width: 968px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .content-area {
                padding: 20px;
            }

            .top-header {
                padding: 16px 20px;
            }

            .page-title {
                font-size: 22px;
            }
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
            <a href="{{ route('teacher.dashboard') }}" class="nav-item active">
                <span class="nav-item-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('teacher.students.create') }}" class="nav-item">
                <span class="nav-item-icon">➕</span>
                <span>Add Student</span>
            </a>
            <a href="{{ route('teacher.students') }}" class="nav-item">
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
            <h1 class="page-title">My Dashboard</h1>
            <div class="user-info-header">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Teacher</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <!-- Stats Grid -->
            <div class="stats-grid">
                <a href="{{ route('teacher.students') }}" class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-title">My Students</div>
                        </div>
                        <div class="stat-icon students">👥</div>
                    </div>
                    <div class="stat-value">{{ $totalStudents }}</div>
                </a>

                <a href="{{ route('teacher.students') }}" class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-title">On Track</div>
                        </div>
                        <div class="stat-icon progress">📈</div>
                    </div>
                    <div class="stat-value">{{ $onTrack }}</div>
                </a>

                <a href="{{ route('teacher.students') }}" class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-title">Need Support</div>
                        </div>
                        <div class="stat-icon struggling">⚠️</div>
                    </div>
                    <div class="stat-value">{{ $needSupport }}</div>
                </a>

                <a href="{{ route('teacher.reports') }}" class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-title">Reports Created</div>
                        </div>
                        <div class="stat-icon reports">📊</div>
                    </div>
                    <div class="stat-value">{{ $totalReports }}</div>
                </a>
            </div>

            <!-- My Students Section -->
            <div class="section-card">
                <div class="section-header">
                    <span class="section-icon">👥</span>
                    <h2 class="section-title">My Students</h2>
                </div>

                @if($recentStudents->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📚</div>
                        <h3>No Students Yet</h3>
                        <p>Start by adding students to track their reading progress.</p>
                        <a href="{{ route('teacher.students.create') }}" class="btn-primary">Add Your First Student</a>
                    </div>
                @else
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="text-align:left;padding:10px 14px;font-size:12px;font-weight:600;color:#6b5d4f;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f5f1eb;">Name</th>
                                <th style="text-align:left;padding:10px 14px;font-size:12px;font-weight:600;color:#6b5d4f;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f5f1eb;">Grade</th>
                                <th style="text-align:left;padding:10px 14px;font-size:12px;font-weight:600;color:#6b5d4f;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f5f1eb;">Status</th>
                                <th style="text-align:left;padding:10px 14px;font-size:12px;font-weight:600;color:#6b5d4f;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f5f1eb;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentStudents as $student)
                                <tr>
                                    <td style="padding:14px;border-bottom:1px solid #f5f1eb;font-size:14px;font-weight:600;color:var(--dark-brown);">{{ $student->name }}</td>
                                    <td style="padding:14px;border-bottom:1px solid #f5f1eb;font-size:14px;color:#6b5d4f;">{{ $student->grade_level }}</td>
                                    <td style="padding:14px;border-bottom:1px solid #f5f1eb;">
                                        @if($student->status === 'on_track')
                                            <span style="padding:3px 10px;background:#d4edda;color:#155724;border-radius:20px;font-size:12px;font-weight:600;">📈 On Track</span>
                                        @else
                                            <span style="padding:3px 10px;background:#f8d7da;color:#721c24;border-radius:20px;font-size:12px;font-weight:600;">⚠️ Needs Support</span>
                                        @endif
                                    </td>
                                    <td style="padding:14px;border-bottom:1px solid #f5f1eb;">
                                        <a href="{{ route('teacher.students.show', $student) }}" style="color:var(--blue);font-size:13px;font-weight:600;text-decoration:none;">View →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($totalStudents > 5)
                        <div style="text-align:center;margin-top:16px;">
                            <a href="{{ route('teacher.students') }}" class="btn-primary">View All {{ $totalStudents }} Students</a>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Teaching Tips -->
            <div class="tips-card">
                <div class="section-header">
                    <span class="section-icon">💡</span>
                    <h2 class="section-title">Teaching Tips</h2>
                </div>

                <ul class="tips-list">
                    <li class="tip-item">
                        <span class="tip-icon">📝</span>
                        <span>Regular assessments help identify students who need extra support early.</span>
                    </li>
                    <li class="tip-item">
                        <span class="tip-icon">🎯</span>
                        <span>Set achievable reading goals to keep students motivated.</span>
                    </li>
                    <li class="tip-item">
                        <span class="tip-icon">👨‍👩‍👧‍👦</span>
                        <span>Encourage parent involvement through progress reports.</span>
                    </li>
                    <li class="tip-item">
                        <span class="tip-icon">📖</span>
                        <span>Diverse reading materials help maintain student interest.</span>
                    </li>
                </ul>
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