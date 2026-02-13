<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TESRead</title>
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
        .nav-item.active { background: var(--sidebar-hover); color: white; border-left-color: var(--ruby-red); }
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

        .main-content { flex: 1; margin-left: 260px; display: flex; flex-direction: column; }
        .top-header {
            background: white; padding: 20px 32px; border-bottom: 2px solid #e5d9c7;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .menu-toggle { display: none; padding: 8px 16px; background: var(--ruby-red); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .page-title { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--dark-brown); }
        .user-info-header { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 14px; color: var(--dark-brown); }
        .user-role { font-size: 12px; color: var(--ruby-red); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; }
        .content-area { flex: 1; padding: 32px; overflow-y: auto; }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white; border-radius: 16px; padding: 24px;
            border: 2px solid #e5d9c7; transition: all .3s;
            position: relative; overflow: hidden;
            text-decoration: none; display: block;
        }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, var(--ruby-red), var(--amber-flame)); }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(134,60,0,.15); }
        .stat-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .stat-title { font-size: 13px; font-weight: 600; color: #6b5d4f; text-transform: uppercase; letter-spacing: .5px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-icon.teachers { background: linear-gradient(135deg, var(--blue), #0d00b3); }
        .stat-icon.admins { background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber)); }
        .stat-icon.students { background: linear-gradient(135deg, var(--amber-flame), #d99400); }
        .stat-icon.reports { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .stat-value { font-family: 'Playfair Display', serif; font-size: 36px; font-weight: 900; color: var(--dark-brown); }

        /* Section */
        .section-card { background: white; border-radius: 16px; padding: 28px; border: 2px solid #e5d9c7; margin-bottom: 24px; }
        .section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .section-header-left { display: flex; align-items: center; gap: 12px; }
        .section-icon { font-size: 24px; }
        .section-title { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: var(--dark-brown); }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, var(--ruby-red), #7a0217);
            color: white; border-radius: 8px; text-decoration: none;
            font-weight: 600; font-size: 14px; transition: transform .2s; white-space: nowrap;
        }
        .btn-primary:hover { transform: translateY(-2px); }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead { background: var(--dark-brown); color: white; }
        .data-table th { padding: 14px 16px; text-align: left; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: .5px; }
        .data-table td { padding: 16px; border-bottom: 1px solid #e5d9c7; font-size: 14px; color: #4a4039; vertical-align: middle; }
        .data-table tbody tr:hover { background: #faf8f5; }
        .data-table tbody tr:last-child td { border-bottom: none; }

        .teacher-info { display: flex; align-items: center; gap: 12px; }
        .teacher-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; flex-shrink: 0; }
        .teacher-details h4 { font-weight: 600; color: var(--dark-brown); margin-bottom: 2px; }
        .teacher-details p { font-size: 12px; color: #8b7d6f; }

        .badge-active { background: #d4edda; color: #155724; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }

        .btn-sm {
            padding: 6px 12px; border-radius: 6px; font-size: 12px;
            font-weight: 600; cursor: pointer; text-decoration: none;
            transition: all .2s; display: inline-flex; align-items: center; gap: 4px;
        }
        .btn-view { background: var(--blue); color: white; }
        .btn-view:hover { background: #0d00b3; }

        .empty-state { text-align: center; padding: 60px 20px; color: #8b7d6f; }
        .empty-icon { font-size: 64px; margin-bottom: 16px; opacity: .5; }
        .empty-state h3 { font-size: 18px; color: var(--dark-brown); margin-bottom: 8px; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .stats-grid { grid-template-columns: 1fr; }
            .data-table { display: block; overflow-x: auto; }
        }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <span class="sidebar-logo-icon">📚</span>
                <div>
                    <div class="sidebar-title">TESRead</div>
                    <div class="sidebar-subtitle">Admin Panel</div>
                </div>
            </div>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                <span class="nav-item-icon">📊</span><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.teachers') }}" class="nav-item">
                <span class="nav-item-icon">👨‍🏫</span><span>Manage Teachers</span>
            </a>
            <a href="{{ route('admin.students') }}" class="nav-item">
                <span class="nav-item-icon">👥</span><span>All Students</span>
            </a>
            <a href="{{ route('admin.reports') }}" class="nav-item">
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

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">System Overview</h1>
            <div class="user-info-header">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <!-- Stats -->
            <div class="stats-grid">
                <a href="{{ route('admin.teachers') }}" class="stat-card">
                    <div class="stat-header">
                        <div><div class="stat-title">Total Teachers</div></div>
                        <div class="stat-icon teachers">👨‍🏫</div>
                    </div>
                    <div class="stat-value">{{ $totalTeachers }}</div>
                </a>

                <div class="stat-card">
                    <div class="stat-header">
                        <div><div class="stat-title">Administrators</div></div>
                        <div class="stat-icon admins">👤</div>
                    </div>
                    <div class="stat-value">{{ $totalAdmins }}</div>
                </div>

                <a href="{{ route('admin.students') }}" class="stat-card">
                    <div class="stat-header">
                        <div><div class="stat-title">Total Students</div></div>
                        <div class="stat-icon students">👥</div>
                    </div>
                    <div class="stat-value">{{ $totalStudents }}</div>
                </a>

                <a href="{{ route('admin.reports') }}" class="stat-card">
                    <div class="stat-header">
                        <div><div class="stat-title">Reading Reports</div></div>
                        <div class="stat-icon reports">📊</div>
                    </div>
                    <div class="stat-value">{{ $totalReports }}</div>
                </a>
            </div>

            <!-- Recent Teachers -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-header-left">
                        <span class="section-icon">👨‍🏫</span>
                        <h2 class="section-title">Recently Registered Teachers</h2>
                    </div>
                    <a href="{{ route('admin.teachers.create') }}" class="btn-primary">➕ Add Teacher</a>
                </div>

                @if($recentTeachers->count() > 0)
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date Registered</th>
                                <th>Teacher</th>
                                <th>Email</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTeachers as $teacher)
                                <tr>
                                    <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="teacher-info">
                                            <div class="teacher-avatar">{{ strtoupper(substr($teacher->name, 0, 1)) }}</div>
                                            <div class="teacher-details">
                                                <h4>{{ $teacher->name }}</h4>
                                                <p>Teacher</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $teacher->email }}</td>
                                    <td>{{ $teacher->students_count ?? 0 }}</td>
                                    <td><span class="badge-active">✅ Active</span></td>
                                    <td>
                                        <a href="{{ route('admin.teachers.show', $teacher) }}" class="btn-sm btn-view">👁 View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($totalTeachers > 10)
                        <div style="text-align:center;margin-top:16px;">
                            <a href="{{ route('admin.teachers') }}" class="btn-primary">View All {{ $totalTeachers }} Teachers</a>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <h3>No Teachers Yet</h3>
                        <p>Add your first teacher to get started.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }</script>
</body>
</html>