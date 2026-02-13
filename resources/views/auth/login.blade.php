<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TESRead</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Work Sans', sans-serif;
            background: linear-gradient(135deg, var(--cream) 0%, #ffe8cc 100%);
            min-height: 100vh;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Background image with blur */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset("images/TES.jpg") }}');            
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(8px);
            z-index: 0;
            opacity: 0.3;
        }

        .main-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1200px;
            display: flex;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 
                0 20px 60px rgba(134, 60, 0, 0.25),
                0 8px 24px rgba(164, 3, 31, 0.15);
            border: 3px solid var(--raw-umber);
        }

        /* Left Panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--ruby-red) 0%, var(--raw-umber) 100%);
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            position: relative;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 176, 0, 0.2) 0%, transparent 70%);
            animation: float 15s ease-in-out infinite;
        }

        .school-logo-container {
            position: relative;
            z-index: 2;
            text-align: center;
            margin-bottom: 40px;
            width: 100%;
        }

        .school-logo {
            width: 200px;
            height: 200px;
            background: white;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
            padding: 20px;
        }

        .school-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .school-name {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 700;
            color: white;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 12px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .school-tagline {
            color: rgba(255, 255, 255, 0.95);
            font-size: 15px;
            text-align: center;
            line-height: 1.5;
            font-weight: 400;
        }

        .announcements-section {
            position: relative;
            z-index: 2;
            width: 100%;
            margin-top: 30px;
        }

        .announcements-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: white;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .announcements-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .announcement-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 14px;
            transition: all 0.3s;
            background: rgba(139, 69, 19, 0.3);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            padding: 16px;
            border: 2px solid rgba(255, 176, 0, 0.3);
        }

        .announcement-item:hover {
            transform: translateX(4px);
            background: rgba(139, 69, 19, 0.4);
            border-color: rgba(255, 176, 0, 0.5);
        }

        .announcement-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .announcement-content {
            flex: 1;
            padding-top: 2px;
        }

        .announcement-title {
            font-size: 15px;
            font-weight: 700;
            color: white;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .announcement-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px;
            line-height: 1.4;
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            padding: 40px;
            max-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, 30px) rotate(5deg); }
        }

        .card {
            width: 100%;
            max-width: 450px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 24px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            margin-bottom: 6px;
        }

        .subtitle {
            color: var(--raw-umber);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 24px;
        }

        .welcome-text h2 {
            color: var(--dark-brown);
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .welcome-text p {
            color: #6b5d4f;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: var(--dark-brown);
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.3px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e0d5c7;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Work Sans', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fefdfb;
        }

        input:focus {
            outline: none;
            border-color: var(--ruby-red);
            background: white;
            box-shadow: 0 0 0 4px rgba(164, 3, 31, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .eye-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--raw-umber);
            font-size: 20px;
            padding: 4px;
            transition: color 0.3s;
        }

        .eye-toggle:hover {
            color: var(--ruby-red);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #6b5d4f;
            cursor: pointer;
            user-select: none;
            transition: color 0.3s;
        }

        .remember-me:hover {
            color: var(--dark-brown);
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
            accent-color: var(--ruby-red);
        }

        .forgot-password {
            color: var(--ruby-red);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: var(--raw-umber);
            text-decoration: underline;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .alert-success {
            background: #e8f8ea;
            color: #28a745;
            border: 2px solid #28a745;
        }

        .alert-danger {
            background: #ffeaea;
            color: var(--tomato-jam);
            border: 2px solid var(--tomato-jam);
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--ruby-red), var(--raw-umber));
            color: white;
            box-shadow: 0 4px 16px rgba(164, 3, 31, 0.3);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(164, 3, 31, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .register-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6b5d4f;
        }

        .register-link a {
            color: var(--ruby-red);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: var(--raw-umber);
            text-decoration: underline;
        }

        @media (max-width: 968px) {
            .main-container {
                flex-direction: column;
                max-height: none;
            }

            .left-panel {
                padding: 40px 30px;
            }

            .school-logo {
                width: 150px;
                height: 150px;
            }

            .school-name {
                font-size: 32px;
            }

            .right-panel {
                padding: 40px 30px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 0;
            }

            .main-container {
                border-radius: 0;
                border: none;
            }

            .school-logo {
                width: 120px;
                height: 120px;
            }

            .school-name {
                font-size: 26px;
            }

            .school-tagline {
                font-size: 13px;
            }

            .announcements-title {
                font-size: 20px;
            }

            .announcement-icon {
                width: 38px;
                height: 38px;
                font-size: 20px;
            }

            .announcement-title {
                font-size: 14px;
            }

            .announcement-text {
                font-size: 11px;
            }

            .logo {
                font-size: 36px;
            }

            .welcome-text h2 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="school-logo-container">
                <div class="school-logo">
                    <!-- Add your school logo here: public/images/TES-logo.jpg -->
                    <img src="{{ asset('images/TES-logo.jpg') }}" alt="Tampugo Elementary School Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <!-- Placeholder (hidden when logo loads) -->
                    <div style="font-size: 64px; color: var(--blue); display: none;">🏫</div>
                </div>
                <h1 class="school-name">Tampugo<br>Elementary School</h1>
                <p class="school-tagline">Digital Reading Progress Monitoring System</p>
            </div>

            <div class="announcements-section">
                <h3 class="announcements-title">Announcements</h3>
                <ul class="announcements-list">
                    <li class="announcement-item">
                        <div class="announcement-icon">📖</div>
                        <div class="announcement-content">
                            <div class="announcement-title">Final Exam</div>
                            <div class="announcement-text">4th Quarter Exam for S.Y 2025-2026</div>
                        </div>
                    </li>
                    <li class="announcement-item">
                        <div class="announcement-icon">🎓</div>
                        <div class="announcement-content">
                            <div class="announcement-title">Graduation Day</div>
                            <div class="announcement-text">Graduation of Grade 6 Students</div>
                        </div>
                    </li>
                    <li class="announcement-item">
                        <div class="announcement-icon">📚</div>
                        <div class="announcement-content">
                            <div class="announcement-title">Reading Program</div>
                            <div class="announcement-text">Daily reading sessions for all grade levels</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="card">
            <div class="logo-section">
                <div class="logo">TESRead</div>
                <div class="subtitle">Digital Reading Progress</div>
            </div>

            <div class="welcome-text">
                <h2>Welcome Back!</h2>
                <p>Sign in to continue monitoring reading progress</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <button type="button" class="eye-toggle" id="togglePassword">
                            👁️
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me" for="remember">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="btn btn-primary">Sign In</button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="{{ route('register') }}">Create Account</a>
            </div>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });
    </script>
</body>
</html>