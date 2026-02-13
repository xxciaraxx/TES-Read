<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Reading Session - TESRead</title>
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

        .form-card { background: white; border-radius: 16px; padding: 32px; border: 2px solid #e5d9c7; max-width: 700px; }
        .form-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; padding-bottom: 20px; border-bottom: 2px solid #f5f1eb; }
        .form-card-icon { font-size: 28px; }
        .form-card-title { font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: var(--dark-brown); }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--dark-brown); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; }
        .form-label .required { color: var(--tomato-jam); }
        .form-control { width: 100%; padding: 12px 16px; border: 2px solid #e5d9c7; border-radius: 10px; font-family: 'Work Sans', sans-serif; font-size: 14px; color: var(--dark-brown); background: white; outline: none; transition: border-color .2s; }
        .form-control:focus { border-color: var(--blue); }
        .form-control.is-invalid { border-color: var(--tomato-jam); }
        textarea.form-control { resize: vertical; min-height: 90px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .invalid-feedback { font-size: 12px; color: var(--tomato-jam); margin-top: 5px; }
        .form-hint { font-size: 12px; color: #8b7d6f; margin-top: 4px; }
        .form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 2px solid #f5f1eb; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: linear-gradient(135deg, var(--blue), #0d00b3); color: white; border: none; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; cursor: pointer; transition: transform .2s; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; }
        .btn-secondary:hover { background: #e5d9c7; }

        /* Score slider */
        .score-group { display: flex; align-items: center; gap: 14px; }
        .score-group input[type=range] { flex: 1; accent-color: var(--blue); }
        .score-display { width: 44px; height: 44px; border-radius: 10px; background: linear-gradient(135deg, var(--blue), #0d00b3); color: white; font-weight: 700; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .form-row, .form-row-3 { grid-template-columns: 1fr; }
        }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } .form-card { padding: 20px; } }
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
            <h1 class="page-title">New Session</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Teacher</div></div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <div class="form-card">
                <div class="form-card-header">
                    <span class="form-card-icon">📖</span>
                    <h2 class="form-card-title">Record Reading Session</h2>
                </div>

                <form method="POST" action="{{ route('teacher.reading-sessions.store') }}">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="student_id">Student <span class="required">*</span></label>
                            <select id="student_id" name="student_id" class="form-control {{ $errors->has('student_id') ? 'is-invalid' : '' }}" required>
                                <option value="">Select a student...</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}"
                                        {{ old('student_id', request('student_id')) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->grade_level }})
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="session_date">Session Date <span class="required">*</span></label>
                            <input type="date" id="session_date" name="session_date" class="form-control {{ $errors->has('session_date') ? 'is-invalid' : '' }}" value="{{ old('session_date', date('Y-m-d')) }}" required>
                            @error('session_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="book_title">Book Title <span class="required">*</span></label>
                        <input type="text" id="book_title" name="book_title" class="form-control {{ $errors->has('book_title') ? 'is-invalid' : '' }}" value="{{ old('book_title') }}" placeholder="e.g. Nate the Great" required>
                        @error('book_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="pages_read">Pages Read <span class="required">*</span></label>
                            <input type="number" id="pages_read" name="pages_read" class="form-control {{ $errors->has('pages_read') ? 'is-invalid' : '' }}" value="{{ old('pages_read') }}" min="1" placeholder="e.g. 12" required>
                            @error('pages_read')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="duration_minutes">Duration (minutes) <span class="required">*</span></label>
                            <input type="number" id="duration_minutes" name="duration_minutes" class="form-control {{ $errors->has('duration_minutes') ? 'is-invalid' : '' }}" value="{{ old('duration_minutes') }}" min="1" placeholder="e.g. 20" required>
                            @error('duration_minutes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="comprehension">Comprehension Score <span class="required">*</span></label>
                        <div class="score-group">
                            <input type="range" id="comprehension" name="comprehension" min="1" max="10" value="{{ old('comprehension', 5) }}" oninput="document.getElementById('comprehension_val').textContent = this.value">
                            <div class="score-display" id="comprehension_val">{{ old('comprehension', 5) }}</div>
                        </div>
                        <div class="form-hint">1 = Struggling, 10 = Excellent understanding</div>
                        @error('comprehension')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="fluency">Fluency Score <span class="required">*</span></label>
                        <div class="score-group">
                            <input type="range" id="fluency" name="fluency" min="1" max="10" value="{{ old('fluency', 5) }}" oninput="document.getElementById('fluency_val').textContent = this.value">
                            <div class="score-display" id="fluency_val">{{ old('fluency', 5) }}</div>
                        </div>
                        <div class="form-hint">1 = Struggling, 10 = Reads smoothly with expression</div>
                        @error('fluency')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Session Notes</label>
                        <textarea id="notes" name="notes" class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" placeholder="Observations, areas to revisit, positive moments...">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><span>✅</span> Save Session</button>
                        <a href="{{ route('teacher.reading-sessions') }}" class="btn-secondary"><span>✖</span> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }</script>
</body>
</html>