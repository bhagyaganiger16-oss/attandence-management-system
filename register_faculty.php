<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: {$_SESSION['role']}/dashboard.php");
    exit();
}

$error = '';
$success = '';
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department_id = intval($_POST['department_id'] ?? 0);
    $password = $_POST['password'] ?? '';
    $confirm_pw = $_POST['confirm_password'] ?? '';

    $form_data = compact('full_name', 'email', 'username', 'phone', 'department_id');

    // Validation
    if (empty($full_name) || empty($email) || empty($username) || empty($password) || empty($confirm_pw)) {
        $error = "All required fields must be filled.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    }
    elseif ($password !== $confirm_pw) {
        $error = "Passwords do not match!";
    }
    elseif (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
        $error = "Username must be 4-30 characters and contain only letters, numbers, or underscores.";
    }
    else {
        // Check duplicate email or username
        $chk = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? OR username = ?");
        mysqli_stmt_bind_param($chk, "ss", $email, $username);
        mysqli_stmt_execute($chk);
        $chk_r = mysqli_stmt_get_result($chk);

        if (mysqli_num_rows($chk_r) > 0) {
            $error = "An account with this email or username already exists.";
        }
        else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn,
                "INSERT INTO users (username, email, password, full_name, role, phone, status, created_at)
                 VALUES (?, ?, ?, ?, 'faculty', ?, 'active', NOW())"
            );
            mysqli_stmt_bind_param($ins, "sssss", $username, $email, $hashed, $full_name, $phone);

            if (mysqli_stmt_execute($ins)) {
                $new_id = mysqli_insert_id($conn);

                // If department provided, you could store in faculty_details (future)
                // For now just log the action
                logAction($new_id, "Faculty Registration", "New faculty registered and active");

                $success = "Registration successful! You can now log in with your credentials.";
                $form_data = []; // Clear form
            }
            else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}

// Fetch departments for dropdown
$depts = mysqli_query($conn, "SELECT id, dept_name FROM departments WHERE status = 'active' ORDER BY dept_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Registration — AttendX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme') || 'dark';
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    <style>
        .register-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            background: var(--bg-primary);
            position: relative;
            overflow: hidden;
        }
        
        /* Dynamic Mesh Background */
        .register-page::before, .register-page::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            pointer-events: none;
            animation: pulse-glow 8s infinite alternate ease-in-out;
        }
        .register-page::before {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(99,102,241,0.2) 0%, transparent 70%);
            top: -10%;
            left: -5%;
        }
        .register-page::after {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(236,72,153,0.15) 0%, transparent 70%);
            bottom: -20%;
            right: -10%;
            animation-delay: -4s;
        }
        @keyframes pulse-glow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.8; }
            100% { transform: scale(1.1) translate(30px, -20px); opacity: 1; }
        }

        /* Glassmorphism Card */
        .register-card {
            background: var(--bg-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 650px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35), 
                        inset 0 1px 0 rgba(255,255,255,0.05);
            position: relative;
            z-index: 1;
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        [data-theme="light"] .register-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
        }

        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(40px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .reg-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .reg-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #fff;
            box-shadow: 0 10px 25px -5px rgba(99,102,241,0.5);
        }
        .reg-icon svg { width: 36px; height: 36px; stroke-width: 2; }
        
        .reg-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-primary);
            margin: 0 0 0.5rem;
            letter-spacing: -0.02em;
        }
        .reg-header p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin: 0;
        }
        
        /* Grid Layout & Inputs */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem 1rem;
        }
        .form-grid .form-group.full { grid-column: 1 / -1; }
        
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-color) 20%, var(--border-color) 80%, transparent);
            margin: 1.5rem 0;
        }
        
        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .section-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .input-group {
            position: relative;
            margin-bottom: 0;
        }
        .form-control {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(99,102,241,0.15), inset 0 2px 4px rgba(0,0,0,0.02);
            transform: translateY(-1px);
        }
        .input-icon {
            color: var(--text-secondary);
            transition: color 0.3s;
        }
        .form-control:focus + .input-icon,
        .input-group:focus-within .input-icon {
            color: var(--primary-color);
        }

        .pw-toggle {
            position: absolute;
            right: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-secondary);
            background: none;
            border: none;
            padding: 0;
            display: flex;
            transition: color 0.2s;
        }
        .pw-toggle:hover { color: var(--text-primary); }
        .pw-toggle svg { width: 18px; height: 18px; }
        .pw-input-wrap { position: relative; }

        .approval-notice {
            background: rgba(16,185,129,0.08); /* Emerald green for positive action */
            border: 1px solid rgba(16,185,129,0.2);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-size: 0.85rem;
            color: #10b981;
            margin-bottom: 2rem;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            line-height: 1.5;
        }
        .approval-notice svg { width: 20px; height: 20px; flex-shrink: 0; margin-top: 1px; }

        .login-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .login-link a:hover { 
            color: var(--primary-hover);
            text-decoration: underline; 
            text-underline-offset: 4px;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
            cursor: pointer;
        }
        
        .strength-bar {
            height: 4px;
            border-radius: 4px;
            background: var(--bg-primary);
            overflow: hidden;
            margin-top: 0.5rem;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
        }
        .strength-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1), background 0.4s;
            width: 0%;
        }
        .match-msg {
            font-size: 0.78rem;
            margin-top: 0.4rem;
            display: none;
            font-weight: 500;
        }

        /* Register Button Aesthetics */
        .login-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            box-shadow: 0 4px 15px -3px rgba(99,102,241,0.4);
            margin-top: 1rem;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(99,102,241,0.5);
        }
        .login-btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 640px) {
            .form-grid { grid-template-columns: 1fr; gap: 1rem; }
            .form-grid .form-group.full { grid-column: 1; }
            .register-card { padding: 2rem 1.5rem; }
        }
        @media (max-width: 480px) {
            .register-card { padding: 1.5rem 1rem; border-radius: 16px; }
            .reg-header h2 { font-size: 1.5rem; }
            .reg-icon { width: 60px; height: 60px; margin-bottom: 1rem; }
            .reg-icon svg { width: 28px; height: 28px; }
            .section-label { font-size: 0.7rem; }
            .login-btn { padding: 0.85rem; font-size: 0.95rem; }
            .approval-notice { padding: 0.75rem; font-size: 0.8rem; }
        }
    </style>
</head>
<body>
    <button id="themeToggle" class="btn btn-ghost" title="Toggle Theme" style="position: fixed; top: 1.5rem; right: 1.5rem; z-index: 1000; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: var(--bg-card); border: 1px solid var(--border-color); box-shadow: var(--shadow-md);">
        <i data-lucide="moon" class="theme-icon-dark"></i>
        <i data-lucide="sun" class="theme-icon-light"></i>
    </button>

    <div class="register-page">
        <div class="register-card">
            <div class="reg-header">
                <div class="reg-icon">
                    <i data-lucide="user-plus"></i>
                </div>
                <h2>Faculty Registration</h2>
                <p>Create your faculty account to get started</p>
            </div>

            <div class="approval-notice">
                <i data-lucide="shield-check"></i>
                <div>
                    <strong style="display:block;margin-bottom:0.2rem;font-size:0.9rem;">Instant Access Granted</strong>
                    <span>Your faculty account will be created and activated immediately upon securely registering below.</span>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i data-lucide="alert-circle" style="width:16px;height:16px;display:inline;margin-right:4px;"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php
endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i data-lucide="check-circle" style="width:16px;height:16px;display:inline;margin-right:4px;"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php
endif; ?>

            <?php if (!$success): ?>
            <form method="POST" id="regForm">
                <p class="section-label">Personal Information</p>
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Full Name <span style="color:#ef4444">*</span></label>
                        <div class="input-group">
                            <i data-lucide="user" class="input-icon"></i>
                            <input type="text" name="full_name" class="form-control"
                                   placeholder="Dr. / Prof. Your Name"
                                   value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                                   required autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span style="color:#ef4444">*</span></label>
                        <div class="input-group">
                            <i data-lucide="mail" class="input-icon"></i>
                            <input type="email" name="email" class="form-control"
                                   placeholder="your@gmail.com"
                                   value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <div class="input-group">
                            <i data-lucide="phone" class="input-icon"></i>
                            <input type="tel" name="phone" class="form-control"
                                   placeholder="10-digit number"
                                   value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
                                   maxlength="15">
                        </div>
                    </div>
                </div>

                <div class="divider"></div>
                <p class="section-label">Account Details</p>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Username <span style="color:#ef4444">*</span></label>
                        <div class="input-group">
                            <i data-lucide="at-sign" class="input-icon"></i>
                            <input type="text" name="username" class="form-control"
                                   placeholder="e.g. prof_john"
                                   value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>"
                                   required pattern="[a-zA-Z0-9_]{4,30}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <div class="input-group" style="padding:0;">
                            <select name="department_id" class="form-control" style="padding-left:1rem;">
                                <option value="0">-- Select Department --</option>
                                <?php while ($dept = mysqli_fetch_assoc($depts)): ?>
                                    <option value="<?php echo $dept['id']; ?>"
                                        <?php echo(($form_data['department_id'] ?? 0) == $dept['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['dept_name']); ?>
                                    </option>
                                <?php
    endwhile; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>
                <p class="section-label">Set Password</p>
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Password <span style="color:#ef4444">*</span></label>
                        <div class="input-group pw-input-wrap">
                            <i data-lucide="lock" class="input-icon"></i>
                            <input type="password" name="password" id="regPw" class="form-control"
                                   placeholder="Minimum 6 characters"
                                   required minlength="6" style="padding-right:3rem;">
                            <button type="button" class="pw-toggle" onclick="togglePw('regPw')">
                                <i data-lucide="eye"></i>
                            </button>
                        </div>
                        <div class="strength-bar"><div class="strength-fill" id="regStrFill"></div></div>
                        <div style="font-size:0.75rem;color:var(--text-secondary);margin-top:0.2rem;" id="regStrText">Enter a password</div>
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Confirm Password <span style="color:#ef4444">*</span></label>
                        <div class="input-group pw-input-wrap">
                            <i data-lucide="lock-keyhole" class="input-icon"></i>
                            <input type="password" name="confirm_password" id="regPwConfirm" class="form-control"
                                   placeholder="Re-enter password"
                                   required style="padding-right:3rem;">
                            <button type="button" class="pw-toggle" onclick="togglePw('regPwConfirm')">
                                <i data-lucide="eye"></i>
                            </button>
                        </div>
                        <div class="match-msg" id="matchMsg"></div>
                    </div>
                </div>

                <button type="submit" class="login-btn" id="submitBtn">
                    <i data-lucide="user-check"></i>
                    Register as Faculty
                </button>
            </form>
            <?php
endif; ?>

            <div class="login-link">
                Already have an account? <a href="index.php">Sign In</a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const h = document.documentElement;
                const t = h.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                h.setAttribute('data-theme', t);
                localStorage.setItem('theme', t);
            });
        }

        function togglePw(id) {
            const inp = document.getElementById(id);
            inp.type = inp.type === 'password' ? 'text' : 'password';
        }

        const regPw = document.getElementById('regPw');
        const regPwC = document.getElementById('regPwConfirm');
        const strFill = document.getElementById('regStrFill');
        const strText = document.getElementById('regStrText');
        const matchMsg = document.getElementById('matchMsg');

        if (regPw) {
            regPw.addEventListener('input', () => {
                const v = regPw.value;
                let score = 0;
                if (v.length >= 6) score++;
                if (/\d/.test(v)) score++;
                if (/[^A-Za-z0-9]/.test(v)) score++;
                if (/[A-Z]/.test(v)) score++;
                const levels = [
                    {pct:0,color:'#ef4444',label:'Too short'},
                    {pct:25,color:'#ef4444',label:'Weak'},
                    {pct:50,color:'#f59e0b',label:'Fair'},
                    {pct:75,color:'#3b82f6',label:'Good'},
                    {pct:100,color:'#10b981',label:'Strong'}
                ];
                const lv = levels[Math.min(score,4)];
                strFill.style.width = lv.pct + '%';
                strFill.style.background = lv.color;
                strText.textContent = v.length === 0 ? 'Enter a password' : lv.label;
                strText.style.color = lv.color;
            });
        }

        if (regPwC) {
            regPwC.addEventListener('input', () => {
                if (!regPwC.value) { matchMsg.style.display = 'none'; return; }
                matchMsg.style.display = 'block';
                if (regPw.value === regPwC.value) {
                    matchMsg.textContent = '✓ Passwords match';
                    matchMsg.style.color = '#10b981';
                } else {
                    matchMsg.textContent = '✗ Passwords do not match';
                    matchMsg.style.color = '#ef4444';
                }
            });
        }

        const form = document.getElementById('regForm');
        if (form) {
            form.addEventListener('submit', e => {
                if (regPw && regPwC && regPw.value !== regPwC.value) {
                    e.preventDefault();
                    alert('Passwords do not match!');
                }
            });
        }
    </script>
</body>
</html>
