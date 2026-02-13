<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Class - TESRead Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --raw-umber: #863c00; --amber-flame: #ffb000; --tomato-jam: #c93131; --ruby-red: #a4031f; --blue: #1600ff; --dark-brown: #2a1810; --sidebar-bg: #1a1410; --sidebar-hover: #2a1f18; }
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

        .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all .2s; margin-bottom: 24px; }
        .btn-back:hover { background: #e5d9c7; }

        .form-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }

        .form-card { background: white; border-radius: 16px; padding: 28px; border: 2px solid #e5d9c7; }
        .form-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 2px solid #f5f1eb; }
        .form-card-icon { font-size: 24px; }
        .form-card-title { font-family: 'Playfair Display', serif; font-size: 20px; font-weight: 700; color: var(--dark-brown); }

        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; font-weight: 700; color: var(--dark-brown); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 7px; }
        .form-label .required { color: var(--tomato-jam); }
        .form-control { width: 100%; padding: 11px 14px; border: 2px solid #e5d9c7; border-radius: 10px; font-family: 'Work Sans', sans-serif; font-size: 14px; color: var(--dark-brown); background: white; outline: none; transition: border-color .2s; }
        .form-control:focus { border-color: var(--ruby-red); }
        .form-control.is-invalid { border-color: var(--tomato-jam); }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .invalid-feedback { font-size: 12px; color: var(--tomato-jam); margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .teacher-select-wrapper { position: relative; }
        .teacher-select-wrapper select { appearance: none; -webkit-appearance: none; padding-right: 36px; }
        .teacher-select-arrow { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); pointer-events: none; font-size: 14px; }

        /* Student picker */
        .student-picker-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .student-picker-actions { display: flex; gap: 8px; }
        .btn-select-action { padding: 5px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; cursor: pointer; border: 2px solid #e5d9c7; background: #f5f1eb; color: var(--dark-brown); transition: all .2s; }
        .btn-select-action:hover { background: #e5d9c7; }

        .student-search { position: relative; margin-bottom: 10px; }
        .student-search input { width: 100%; padding: 9px 14px 9px 36px; border: 2px solid #e5d9c7; border-radius: 8px; font-family: 'Work Sans', sans-serif; font-size: 13px; outline: none; transition: border-color .2s; }
        .student-search input:focus { border-color: var(--ruby-red); }
        .student-search-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 14px; opacity: .4; }

        .student-list { border: 2px solid #e5d9c7; border-radius: 10px; max-height: 380px; overflow-y: auto; }
        .student-item { display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-bottom: 1px solid #f5f1eb; cursor: pointer; transition: background .15s; }
        .student-item:last-child { border-bottom: none; }
        .student-item:hover { background: #fef8f0; }
        .student-item.selected { background: #eef1ff; }
        .student-item input[type="checkbox"] { width: 16px; height: 16px; accent-color: var(--ruby-red); cursor: pointer; flex-shrink: 0; }
        .student-avatar-sm { width: 32px; height: 32px; background: linear-gradient(135deg, var(--blue), #0d00b3); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 12px; flex-shrink: 0; }
        .student-item-info { flex: 1; }
        .student-item-name { font-size: 14px; font-weight: 600; color: var(--dark-brown); }
        .student-item-grade { font-size: 12px; color: #8b7d6f; }
        .student-item-enrolled { font-size: 11px; color: var(--ruby-red); font-weight: 600; background: #f8d7da; padding: 1px 7px; border-radius: 10px; }

        .selected-count { font-size: 12px; color: var(--ruby-red); font-weight: 600; margin-top: 8px; }

        .form-actions { display: flex; gap: 12px; margin-top: 24px; padding-top: 18px; border-top: 2px solid #f5f1eb; grid-column: 1 / -1; }
        .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: linear-gradient(135deg, var(--ruby-red), #7a0217); color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: transform .2s; }
        .btn-primary:hover { transform: translateY(-2px); }
        .btn-secondary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: #f5f1eb; color: var(--dark-brown); border: 2px solid #e5d9c7; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; cursor: pointer; transition: all .2s; }
        .btn-secondary:hover { background: #e5d9c7; }

        @media (max-width: 1100px) { .form-layout { grid-template-columns: 1fr; } }
        @media (max-width: 968px) { .sidebar { transform: translateX(-100%); transition: transform .3s; } .sidebar.active { transform: translateX(0); } .main-content { margin-left: 0; } .menu-toggle { display: block; } .form-row { grid-template-columns: 1fr; } }
        @media (max-width: 576px) { .content-area { padding: 20px; } .top-header { padding: 16px 20px; } .page-title { font-size: 22px; } .form-card { padding: 20px; } }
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
            <h1 class="page-title">Edit Class</h1>
            <div class="user-info-header">
                <div class="user-details"><div class="user-name">{{ Auth::user()->name }}</div><div class="user-role">Administrator</div></div>
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            </div>
        </div>

        <div class="content-area">
            <a href="{{ route('admin.classes.show', $class) }}" class="btn-back">← Back to Class</a>

            <form method="POST" action="{{ route('admin.classes.update', $class) }}">
                @csrf
                @method('PUT')

                <div class="form-layout">

                    <!-- Left: Class details + Teacher -->
                    <div>
                        <div class="form-card" style="margin-bottom:24px;">
                            <div class="form-card-header">
                                <span class="form-card-icon">🏫</span>
                                <h2 class="form-card-title">Class Details</h2>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="name">Class Name <span class="required">*</span></label>
                                <input type="text" id="name" name="name"
                                    class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                    value="{{ old('name', $class->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="grade_level">Grade Level <span class="required">*</span></label>
                                    <select id="grade_level" name="grade_level"
                                        class="form-control {{ $errors->has('grade_level') ? 'is-invalid' : '' }}" required>
                                        @foreach(['Kindergarten','Grade 1','Grade 2','Grade 3','Grade 4','Grade 5','Grade 6'] as $grade)
                                            <option value="{{ $grade }}"
                                                {{ old('grade_level', $class->grade_level) == $grade ? 'selected' : '' }}>
                                                {{ $grade }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('grade_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="school_year">School Year</label>
                                    <input type="text" id="school_year" name="school_year"
                                        class="form-control"
                                        value="{{ old('school_year', $class->school_year) }}"
                                        placeholder="e.g. 2025–2026">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <textarea id="description" name="description" class="form-control"
                                    placeholder="Optional notes about this class...">{{ old('description', $class->description) }}</textarea>
                            </div>
                        </div>

                        <!-- Teacher Assignment -->
                        <div class="form-card">
                            <div class="form-card-header">
                                <span class="form-card-icon">👨‍🏫</span>
                                <h2 class="form-card-title">Assigned Teacher</h2>
                            </div>

                            @if($class->teacher)
                                <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#f5f1eb;border-radius:10px;margin-bottom:14px;">
                                    <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--blue),#0d00b3);border-radius:9px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:14px;flex-shrink:0;">
                                        {{ strtoupper(substr($class->teacher->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:600;font-size:14px;color:var(--dark-brown);">{{ $class->teacher->name }}</div>
                                        <div style="font-size:12px;color:#8b7d6f;">Currently assigned</div>
                                    </div>
                                </div>
                            @endif

                            <div class="form-group" style="margin-bottom:0;">
                                <label class="form-label" for="teacher_id">Change Teacher</label>
                                <div class="teacher-select-wrapper">
                                    <select id="teacher_id" name="teacher_id"
                                        class="form-control {{ $errors->has('teacher_id') ? 'is-invalid' : '' }}">
                                        <option value="">— No teacher —</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}"
                                                {{ old('teacher_id', $class->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->name }} · {{ $teacher->email }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="teacher-select-arrow">▾</span>
                                </div>
                                @error('teacher_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right: Student Picker -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <span class="form-card-icon">👥</span>
                            <h2 class="form-card-title">Manage Students</h2>
                        </div>

                        @if($allStudents->isEmpty())
                            <p style="font-size:14px;color:#8b7d6f;font-style:italic;">No students available.</p>
                        @else
                            <div class="student-picker-header">
                                <span style="font-size:12px;color:#6b5d4f;font-weight:600;">{{ count($enrolledIds) }} currently enrolled</span>
                                <div class="student-picker-actions">
                                    <button type="button" class="btn-select-action" onclick="selectAll()">Select All</button>
                                    <button type="button" class="btn-select-action" onclick="clearAll()">Clear All</button>
                                </div>
                            </div>

                            <div class="student-search">
                                <span class="student-search-icon">🔍</span>
                                <input type="text" id="studentSearch" placeholder="Search students..." oninput="filterStudents()">
                            </div>

                            <div class="student-list" id="studentList">
                                @foreach($allStudents as $student)
                                    @php $isEnrolled = in_array($student->id, $enrolledIds); @endphp
                                    <label class="student-item {{ $isEnrolled ? 'selected' : '' }}" id="row-{{ $student->id }}"
                                           data-name="{{ strtolower($student->name) }}">
                                        <input
                                            type="checkbox"
                                            name="students[]"
                                            value="{{ $student->id }}"
                                            {{ in_array($student->id, old('students', $enrolledIds)) ? 'checked' : '' }}
                                            onchange="toggleRow(this)"
                                        >
                                        <div class="student-avatar-sm">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                                        <div class="student-item-info">
                                            <div class="student-item-name">{{ $student->name }}</div>
                                            <div class="student-item-grade">{{ $student->grade_level }}{{ $student->age ? ' · Age '.$student->age : '' }}</div>
                                        </div>
                                        @if($isEnrolled)
                                            <span class="student-item-enrolled">Enrolled</span>
                                        @endif
                                    </label>
                                @endforeach
                            </div>

                            <div class="selected-count" id="selectedCount"></div>
                        @endif
                    </div>

                    <!-- Submit -->
                    <div class="form-actions">
                        <button type="submit" class="btn-primary"><span>💾</span> Save Changes</button>
                        <a href="{{ route('admin.classes.show', $class) }}" class="btn-secondary"><span>✖</span> Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('active'); }

        function toggleRow(cb) {
            cb.closest('.student-item').classList.toggle('selected', cb.checked);
            updateCount();
        }

        function filterStudents() {
            const q = document.getElementById('studentSearch').value.toLowerCase();
            document.querySelectorAll('.student-item').forEach(item => {
                item.style.display = item.dataset.name.includes(q) ? '' : 'none';
            });
        }

        function selectAll() {
            document.querySelectorAll('input[name="students[]"]').forEach(cb => {
                cb.checked = true;
                cb.closest('.student-item').classList.add('selected');
            });
            updateCount();
        }

        function clearAll() {
            document.querySelectorAll('input[name="students[]"]').forEach(cb => {
                cb.checked = false;
                cb.closest('.student-item').classList.remove('selected');
            });
            updateCount();
        }

        function updateCount() {
            const count = document.querySelectorAll('input[name="students[]"]:checked').length;
            document.getElementById('selectedCount').textContent =
                count + ' student' + (count !== 1 ? 's' : '') + ' selected';
        }

        updateCount();
    </script>
</body>
</html>