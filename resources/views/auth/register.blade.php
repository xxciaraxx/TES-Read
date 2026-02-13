<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TESRead</title>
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
            padding: 10px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, var(--amber-flame)20, transparent 70%);
            opacity: 0.3;
            animation: float 8s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--ruby-red)20, transparent 70%);
            opacity: 0.2;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, 30px) rotate(5deg); }
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 480px;
            max-height: 100vh;
            overflow-y: auto;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 
                0 20px 60px rgba(134, 60, 0, 0.15),
                0 8px 24px rgba(164, 3, 31, 0.08);
            border: 3px solid var(--raw-umber);
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--ruby-red), var(--amber-flame), var(--blue));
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

        .form-group {
            margin-bottom: 18px;
            animation: fadeIn 0.6s ease-out backwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        select {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e0d5c7;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Work Sans', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: #fefdfb;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23863c00' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--ruby-red);
            background: white;
            box-shadow: 0 0 0 4px rgba(164, 3, 31, 0.1);
        }

        .hint-text {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            color: #8b7d6f;
            font-style: italic;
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

        .password-strength {
            margin-top: 10px;
            padding: 10px;
            border-radius: 8px;
            background: #f8f5f0;
            border-left: 4px solid var(--amber-flame);
            display: none;
        }

        .password-strength.visible {
            display: block;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                max-height: 0;
                padding: 0 12px;
            }
            to {
                opacity: 1;
                max-height: 200px;
                padding: 12px;
            }
        }

        .strength-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .strength-bar {
            flex: 1;
            height: 5px;
            background: #e0d5c7;
            border-radius: 3px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 3px;
        }

        .strength-fill.weak {
            width: 33%;
            background: var(--tomato-jam);
        }

        .strength-fill.medium {
            width: 66%;
            background: var(--amber-flame);
        }

        .strength-fill.strong {
            width: 100%;
            background: #28a745;
        }

        .strength-text {
            font-weight: 600;
            font-size: 13px;
        }

        .strength-text.weak { color: var(--tomato-jam); }
        .strength-text.medium { color: var(--amber-flame); }
        .strength-text.strong { color: #28a745; }

        .requirements {
            font-size: 11px;
            color: #6b5d4f;
            line-height: 1.5;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 2px 0;
        }

        .requirement::before {
            content: '○';
            color: #c0b5a7;
            font-weight: bold;
        }

        .requirement.met::before {
            content: '✓';
            color: #28a745;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            font-weight: 500;
            display: none;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .alert.visible {
            display: block;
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
            animation: fadeIn 0.6s ease-out 0.5s backwards;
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

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6b5d4f;
            animation: fadeIn 0.6s ease-out 0.6s backwards;
        }

        .login-link a {
            color: var(--ruby-red);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: var(--raw-umber);
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .card {
                padding: 24px 20px;
            }

            .logo {
                font-size: 36px;
            }

            body::before,
            body::after {
                width: 300px;
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo-section">
                <div class="logo">TESRead</div>
                <div class="subtitle">Create Your Account</div>
            </div>

            <div id="alertBox" class="alert alert-danger"></div>

            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-group">
                    <label for="role">Register As</label>
                    <select id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required autocomplete="name">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>

                <!-- Teacher Verification Question -->
                <div class="form-group" id="teacherQuestion" style="display: none;">
                    <label for="school_answer">What is the name of your school?</label>
                    <input type="text" id="school_answer" name="school_answer" autocomplete="off" placeholder="Enter your school name">
                    <small class="hint-text">Answer: Tampugo Elementary School</small>
                </div>

                <!-- Admin Verification Password -->
                <div class="form-group" id="adminPassword" style="display: none;">
                    <label for="admin_code">Administrator Access Code</label>
                    <input type="password" id="admin_code" name="admin_code" autocomplete="off" placeholder="Enter admin access code">
                    <small class="hint-text">Only authorized administrators have this code</small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                        <button type="button" class="eye-toggle" id="togglePassword">
                            👁️
                        </button>
                    </div>
                    <div id="passwordStrength" class="password-strength">
                        <div class="strength-indicator">
                            <div class="strength-bar">
                                <div id="strengthFill" class="strength-fill"></div>
                            </div>
                            <span id="strengthText" class="strength-text"></span>
                        </div>
                        <div class="requirements">
                            <div class="requirement" id="req-length">Minimum 8 to 12 characters</div>
                            <div class="requirement" id="req-uppercase">At least 1 uppercase</div>
                            <div class="requirement" id="req-lowercase">At least 1 lowercase</div>
                            <div class="requirement" id="req-number">At least 1 number</div>
                            <div class="requirement" id="req-special">At least 1 special character</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">Create Account</button>
            </form>

            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordConfirmation = document.getElementById('password_confirmation');
        const strengthBox = document.getElementById('passwordStrength');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const togglePassword = document.getElementById('togglePassword');
        const form = document.getElementById('registerForm');
        const alertBox = document.getElementById('alertBox');
        const roleSelect = document.getElementById('role');
        const teacherQuestion = document.getElementById('teacherQuestion');
        const adminPassword = document.getElementById('adminPassword');
        const schoolAnswer = document.getElementById('school_answer');
        const adminCode = document.getElementById('admin_code');

        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            lowercase: document.getElementById('req-lowercase'),
            number: document.getElementById('req-number'),
            special: document.getElementById('req-special')
        };

        // Role selection handler
        roleSelect.addEventListener('change', function() {
            const selectedRole = this.value;
            
            // Hide both verification fields
            teacherQuestion.style.display = 'none';
            adminPassword.style.display = 'none';
            
            // Remove required attribute from both
            schoolAnswer.removeAttribute('required');
            adminCode.removeAttribute('required');
            
            // Show appropriate verification field
            if (selectedRole === 'teacher') {
                teacherQuestion.style.display = 'block';
                schoolAnswer.setAttribute('required', 'required');
            } else if (selectedRole === 'admin') {
                adminPassword.style.display = 'block';
                adminCode.setAttribute('required', 'required');
            }
        });

        // Toggle password visibility
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });

        // Password strength checker
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthBox.classList.remove('visible');
                return;
            }

            strengthBox.classList.add('visible');

            // Check requirements (minimum 8, recommended 8-12, maximum 50)
            const hasLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

            // Update requirement indicators
            requirements.length.classList.toggle('met', hasLength);
            requirements.uppercase.classList.toggle('met', hasUppercase);
            requirements.lowercase.classList.toggle('met', hasLowercase);
            requirements.number.classList.toggle('met', hasNumber);
            requirements.special.classList.toggle('met', hasSpecial);

            // Calculate strength
            let strength = 0;
            if (hasLength) strength++;
            if (hasUppercase) strength++;
            if (hasLowercase) strength++;
            if (hasNumber) strength++;
            if (hasSpecial) strength++;

            // Update strength indicator
            strengthFill.className = 'strength-fill';
            strengthText.className = 'strength-text';

            if (strength <= 2) {
                strengthFill.classList.add('weak');
                strengthText.classList.add('weak');
                strengthText.textContent = 'Weak';
            } else if (strength <= 4) {
                strengthFill.classList.add('medium');
                strengthText.classList.add('medium');
                strengthText.textContent = 'Medium';
            } else {
                strengthFill.classList.add('strong');
                strengthText.classList.add('strong');
                strengthText.textContent = 'Strong';
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alertBox.classList.remove('visible');

            const role = roleSelect.value;
            const password = passwordInput.value;
            const confirmation = passwordConfirmation.value;

            // Check if role is selected
            if (!role) {
                showAlert('Please select a role (Teacher or Administrator).');
                return;
            }

            // Verify teacher school answer
            if (role === 'teacher') {
                const answer = schoolAnswer.value.trim().toLowerCase();
                const correctAnswer = 'tampugo elementary school';
                
                if (answer !== correctAnswer) {
                    showAlert('Incorrect school name. Please verify you are from Tampugo Elementary School.');
                    return;
                }
            }

            // Verify admin code
            if (role === 'admin') {
                const code = adminCode.value;
                const correctCode = 'TESRead2026Admin';
                
                if (code !== correctCode) {
                    showAlert('Invalid administrator access code. Only authorized administrators can register.');
                    return;
                }
            }

            // Check if passwords match
            if (password !== confirmation) {
                showAlert('Passwords do not match. Please try again.');
                return;
            }

            // Check password length (minimum 8, maximum 50)
            if (password.length < 8) {
                showAlert('Password must be at least 8 characters long.');
                return;
            }

            if (password.length > 50) {
                showAlert('Password must not exceed 50 characters.');
                return;
            }

            // Check password strength requirements
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

            const isStrong = hasUppercase && hasLowercase && hasNumber && hasSpecial;

            if (!isStrong) {
                showAlert('Please create a strong password that meets all requirements.');
                return;
            }

            // If all validations pass, submit the form
            form.submit();
        });

        function showAlert(message) {
            alertBox.textContent = message;
            alertBox.classList.add('visible');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</body>
</html>