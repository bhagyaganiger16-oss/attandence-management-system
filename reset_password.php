<?php
require_once 'includes/config.php';

// Must have completed OTP verification
if (!isset($_SESSION['otp_email']) || !isset($_SESSION['otp_verified']) || !$_SESSION['otp_verified']) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['otp_email'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long.";
    }
    elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match! Please re-type carefully.";
    }
    else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $hashed, $email);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            // Clear session data
            unset($_SESSION['otp_email'], $_SESSION['otp_verified']);

            // Log action
            $user_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
            mysqli_stmt_bind_param($user_stmt, "s", $email);
            mysqli_stmt_execute($user_stmt);
            $ur = mysqli_stmt_get_result($user_stmt);
            if ($u = mysqli_fetch_assoc($ur)) {
                logAction($u['id'], "Password Reset", "Password reset via OTP");
            }

            $_SESSION['reset_success'] = true;
            header("Location: index.php?reset=success");
            exit();
        }
        else {
            $error = "Failed to update password. Please try again.";
        }
    }
}

// Password strength helper for JS
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — AttendX</title>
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
        .auth-page {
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
        .auth-page::before, .auth-page::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            pointer-events: none;
            animation: pulse-glow 8s infinite alternate ease-in-out;
        }
        .auth-page::before {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%);
            top: -10%;
            left: -5%;
        }
        .auth-page::after {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 70%);
            bottom: -20%;
            right: -10%;
            animation-delay: -4s;
        }
        @keyframes pulse-glow {
            0% { transform: scale(1) translate(0, 0); opacity: 0.8; }
            100% { transform: scale(1.1) translate(30px, -20px); opacity: 1; }
        }

        /* Glassmorphism Card */
        .auth-card {
            background: var(--bg-card);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35), 
                        inset 0 1px 0 rgba(255,255,255,0.05);
            position: relative;
            z-index: 1;
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        [data-theme="light"] .auth-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.1);
        }

        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(40px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .auth-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, #10b981, #059669);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #fff;
            box-shadow: 0 10px 25px -5px rgba(16,185,129,0.5);
        }
        .auth-icon svg { width: 36px; height: 36px; stroke-width: 2; }
        
        .auth-card h2 {
            text-align: center;
            margin: 0 0 0.5rem;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }
        .auth-card .subtitle {
            text-align: center;
            color: var(--text-secondary);
            margin: 0 0 2rem;
            font-size: 0.95rem;
        }
        
        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(16,185,129,0.12);
            color: #10b981;
            border: 1px solid rgba(16,185,129,0.25);
            border-radius: 20px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }
        /* Form Inputs Aesthetics */
        .form-control {
            border-radius: 12px;
            border: 2px solid var(--border-color);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16,185,129,0.15), inset 0 2px 4px rgba(0,0,0,0.02);
            transform: translateY(-1px);
        }
        .input-icon {
            color: var(--text-secondary);
            transition: color 0.3s;
        }
        .form-control:focus + .input-icon,
        .input-group:focus-within .input-icon {
            color: #10b981;
        }

        .password-strength {
            margin-top: 0.75rem;
        }
        .strength-bar {
            height: 4px;
            border-radius: 4px;
            background: var(--bg-primary);
            overflow: hidden;
            margin-top: 0.3rem;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
        }
        .strength-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1), background 0.4s;
            width: 0%;
        }
        .strength-text {
            font-size: 0.75rem;
            margin-top: 0.3rem;
            font-weight: 500;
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
        
        .pw-input-wrap {
            position: relative;
        }
        .requirement {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-top: 0.4rem;
        }
        .requirement.met { color: #10b981; }
        .requirement svg { width: 14px; height: 14px; }
        
        /* Reset Button Aesthetics */
        .login-btn {
            background: linear-gradient(135deg, #10b981, #059669);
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
            box-shadow: 0 4px 15px -3px rgba(16,185,129,0.4);
            margin-top: 2rem;
            width: 100%;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(16,185,129,0.5);
        }
        .login-btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 640px) {
            .auth-card { padding: 2rem 1.5rem; }
            .auth-card h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>
    <button id="themeToggle" class="btn btn-ghost" title="Toggle Theme" style="position: fixed; top: 1.5rem; right: 1.5rem; z-index: 1000; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: var(--bg-card); border: 1px solid var(--border-color); box-shadow: var(--shadow-md);">
        <i data-lucide="moon" class="theme-icon-dark"></i>
        <i data-lucide="sun" class="theme-icon-light"></i>
    </button>

    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-icon">
                <i data-lucide="key-round"></i>
            </div>
            <h2>New Password</h2>
            <p class="subtitle">Create a strong new password for your account</p>

            <div class="step-badge">
                <i data-lucide="circle-check"></i>
                Step 3 of 3 — Set Password
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i data-lucide="alert-circle" style="width:16px;height:16px;display:inline;margin-right:4px;"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php
endif; ?>

            <form method="POST" id="resetForm">
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <div class="input-group pw-input-wrap">
                        <i data-lucide="lock" class="input-icon"></i>
                        <input type="password" name="new_password" id="newPassword" class="form-control"
                               placeholder="Enter new password" required minlength="6"
                               style="padding-right:3rem;">
                        <button type="button" class="pw-toggle" onclick="togglePassword('newPassword','eyeNew')" id="eyeNew">
                            <i data-lucide="eye" id="eyeNewIcon"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                        <div class="strength-text" id="strengthText" style="color:var(--text-secondary);">Enter a password</div>
                    </div>
                    <div id="req1" class="requirement"><i data-lucide="circle"></i> At least 6 characters</div>
                    <div id="req2" class="requirement"><i data-lucide="circle"></i> Contains a number</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Re-type New Password</label>
                    <div class="input-group pw-input-wrap">
                        <i data-lucide="lock-keyhole" class="input-icon"></i>
                        <input type="password" name="confirm_password" id="confirmPassword" class="form-control"
                               placeholder="Re-enter new password" required
                               style="padding-right:3rem;">
                        <button type="button" class="pw-toggle" onclick="togglePassword('confirmPassword','eyeConfirm')" id="eyeConfirm">
                            <i data-lucide="eye" id="eyeConfirmIcon"></i>
                        </button>
                    </div>
                    <div id="matchMsg" class="requirement" style="display:none;"></div>
                </div>

                <button type="submit" class="login-btn">
                    <i data-lucide="check-circle"></i>
                    Reset Password
                </button>
            </form>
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

        function togglePassword(inputId) {
            const inp = document.getElementById(inputId);
            const isHidden = inp.type === 'password';
            inp.type = isHidden ? 'text' : 'password';
            lucide.createIcons();
        }

        const newPw = document.getElementById('newPassword');
        const confirmPw = document.getElementById('confirmPassword');
        const fill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const req1 = document.getElementById('req1');
        const req2 = document.getElementById('req2');
        const matchMsg = document.getElementById('matchMsg');

        function checkStrength(val) {
            let score = 0;
            const hasLen = val.length >= 6;
            const hasNum = /\d/.test(val);
            const hasSym = /[^A-Za-z0-9]/.test(val);
            const hasUpper = /[A-Z]/.test(val);
            if (hasLen) score++;
            if (hasNum) score++;
            if (hasSym) score++;
            if (hasUpper) score++;

            req1.className = 'requirement' + (hasLen ? ' met' : '');
            req2.className = 'requirement' + (hasNum ? ' met' : '');

            const levels = [
                {pct:0,   color:'#ef4444', label:'Too short'},
                {pct:25,  color:'#ef4444', label:'Weak'},
                {pct:50,  color:'#f59e0b', label:'Fair'},
                {pct:75,  color:'#3b82f6', label:'Good'},
                {pct:100, color:'#10b981', label:'Strong'},
            ];
            const lv = levels[Math.min(score, 4)];
            fill.style.width = lv.pct + '%';
            fill.style.background = lv.color;
            strengthText.textContent = val.length === 0 ? 'Enter a password' : lv.label;
            strengthText.style.color = lv.color;
        }

        newPw.addEventListener('input', () => checkStrength(newPw.value));

        function checkMatch() {
            if (!confirmPw.value) { matchMsg.style.display = 'none'; return; }
            matchMsg.style.display = 'flex';
            if (newPw.value === confirmPw.value) {
                matchMsg.innerHTML = '<i data-lucide="check-circle" style="width:14px;height:14px;"></i> Passwords match';
                matchMsg.style.color = '#10b981';
            } else {
                matchMsg.innerHTML = '<i data-lucide="x-circle" style="width:14px;height:14px;"></i> Passwords do not match';
                matchMsg.style.color = '#ef4444';
            }
            lucide.createIcons();
        }
        confirmPw.addEventListener('input', checkMatch);

        document.getElementById('resetForm').addEventListener('submit', e => {
            if (newPw.value !== confirmPw.value) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });
    </script>
</body>
</html>
