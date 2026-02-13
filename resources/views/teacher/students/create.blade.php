<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - TESRead</title>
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
            font-size: 14px; font-weight: 500; cursor: pointer;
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
            background: white; padding: 20px 32px; border-bottom: 2px solid #e5d9c7;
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

        /* Form */
        .form-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            border: 2px solid #e5d9c7;
            max-width: 680px;
        }

        .form-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f5f1eb;
        }

        .form-card-icon { font-size: 28px; }

        .form-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--dark-brown);
        }

        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--dark-brown);
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 8px;
        }

        .form-label .required { color: var(--tomato-jam); }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5d9c7;
            border-radius: 10px;
            font-family: 'Work Sans', sans-serif;
            font-size: 14px;
            color: var(--dark-brown);
            background: white;
            outline: none;
            transition: border-color .2s;
        }

        .form-control:focus { border-color: var(--blue); }
        .form-control.is-invalid { border-color: var(--tomato-jam); }

        textarea.form-control { resize: vertical; min-height: 100px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .invalid-feedback {
            font-size: 12px;
            color: var(--tomato-jam);
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 2px solid #f5f1eb;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: linear-gradient(135deg, var(--blue), #0d00b3);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: transform .2s;
        }
        .btn-primary:hover { transform: translateY(-2px); }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: #f5f1eb;
            color: var(--dark-brown);
            border: 2px solid #e5d9c7;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all .2s;
        }
        .btn-secondary:hover { background: #e5d9c7; }

        @media (max-width: 968px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s; }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .form-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 576px) {
            .content-area { padding: 20px; }
            .top-header { padding: 16px 20px; }
            .page-title { font-size: 22px; }
            .form-card { padding: 20px; }
        }
    </style>
</head>
<body>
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
            <a href="{{ route('teacher.students.create') }}" class="nav-item active">
                <span class="nav-item-icon">➕</span><span>Add Student</span>
            </a>
            <a href="{{ route('teacher.students') }}" class="nav-item">
                <span class="nav-item-icon">👥</span><span>My Students</span>
            </a>
            <a href="{{ route('teacher.reading-sessions') }}" class="nav-item">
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

    <div class="main-content">
        <div class="top-header">
            <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>
            <h1 class="page-title">Add Student</h1>
            <div class="user-info-header">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Teacher</div>
                </div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <div class="form-card">
                <div class="form-card-header">
                    <span class="form-card-icon">🎓</span>
                    <h2 class="form-card-title">New Student Information</h2>
                </div>

                <form method="POST" action="{{ route('teacher.students.store') }}">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">
                                Full Name <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                value="{{ old('name') }}"
                                placeholder="e.g. Maria Santos"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="grade_level">
                                Grade Level <span class="required">*</span>
                            </label>
                            <select id="grade_level" name="grade_level" class="form-control {{ $errors->has('grade_level') ? 'is-invalid' : '' }}" required>
                                <option value="">Select grade...</option>
                                <option value="Kindergarten" {{ old('grade_level') == 'Kindergarten' ? 'selected' : '' }}>Kindergarten</option>
                                <option value="Grade 1" {{ old('grade_level') == 'Grade 1' ? 'selected' : '' }}>Grade 1</option>
                                <option value="Grade 2" {{ old('grade_level') == 'Grade 2' ? 'selected' : '' }}>Grade 2</option>
                                <option value="Grade 3" {{ old('grade_level') == 'Grade 3' ? 'selected' : '' }}>Grade 3</option>
                                <option value="Grade 4" {{ old('grade_level') == 'Grade 4' ? 'selected' : '' }}>Grade 4</option>
                                <option value="Grade 5" {{ old('grade_level') == 'Grade 5' ? 'selected' : '' }}>Grade 5</option>
                                <option value="Grade 6" {{ old('grade_level') == 'Grade 6' ? 'selected' : '' }}>Grade 6</option>
                            </select>
                            @error('grade_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group" style="max-width: 200px;">
                        <label class="form-label" for="age">Age</label>
                        <input
                            type="number"
                            id="age"
                            name="age"
                            class="form-control {{ $errors->has('age') ? 'is-invalid' : '' }}"
                            value="{{ old('age') }}"
                            min="4" max="18"
                            placeholder="e.g. 8"
                        >
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Notes / Observations</label>
                        <textarea
                            id="notes"
                            name="notes"
                            class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}"
                            placeholder="Any observations, learning needs, or relevant background..."
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <span>✅</span> Add Student
                        </button>
                        <a href="{{ route('teacher.students') }}" class="btn-secondary">
                            <span>✖</span> Cancel
                        </a>
                    </div>
                </form>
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