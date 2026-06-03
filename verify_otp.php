<?php
require_once 'includes/config.php';

// If not in OTP flow, redirect
if (!isset($_SESSION['otp_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['otp_email'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = trim($_POST['otp'] ?? '');

    if (empty($entered_otp)) {
        $error = "Please enter the OTP sent to your email.";
    }
    else {
        // Validate OTP
        $stmt = mysqli_prepare($conn, "SELECT id FROM password_resets WHERE email = ? AND otp = ? AND used = 0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ss", $email, $entered_otp);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            // Mark OTP as used
            $upd = mysqli_prepare($conn, "UPDATE password_resets SET used = 1 WHERE id = ?");
            mysqli_stmt_bind_param($upd, "i", $row['id']);
            mysqli_stmt_execute($upd);

            // Store verified flag in session
            $_SESSION['otp_verified'] = true;
            unset($_SESSION['dev_otp']);

            header("Location: reset_password.php");
            exit();
        }
        else {
            // Check if OTP exists but expired
            $stmt2 = mysqli_prepare($conn, "SELECT id FROM password_resets WHERE email = ? AND otp = ? AND used = 0");
            mysqli_stmt_bind_param($stmt2, "ss", $email, $entered_otp);
            mysqli_stmt_execute($stmt2);
            $r2 = mysqli_stmt_get_result($stmt2);
            if (mysqli_num_rows($r2) > 0) {
                $error = "This OTP has expired. Please request a new one.";
            }
            else {
                $error = "Wrong OTP! Please check your email and try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP — AttendX</title>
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
            background: var(--bg-primary);
            position: relative;
            overflow: hidden;
        }
        .auth-page::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, hsla(258,80%,50%,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, hsla(200,80%,50%,0.12) 0%, transparent 60%);
            pointer-events: none;
        }
        .auth-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
            animation: slideUp 0.4s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .auth-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #fff;
        }
        .auth-icon svg { width: 32px; height: 32px; }
        .auth-card h2 {
            text-align: center;
            margin: 0 0 0.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }
        .auth-card .subtitle {
            text-align: center;
            color: var(--text-secondary);
            margin: 0 0 2rem;
            font-size: 0.9rem;
        }
        .email-highlight {
            display: inline-block;
            background: rgba(99,102,241,0.12);
            color: var(--primary-color);
            border-radius: 6px;
            padding: 0.1rem 0.5rem;
            font-weight: 600;
            word-break: break-all;
        }
        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: rgba(99,102,241,0.15);
            color: var(--primary-color);
            border: 1px solid rgba(99,102,241,0.3);
            border-radius: 20px;
            padding: 0.3rem 0.8rem;
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        .otp-input-wrapper {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .otp-digit {
            width: 50px;
            height: 56px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            border-radius: 12px;
            border: 2px solid var(--border-color);
            background: var(--bg-secondary);
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            caret-color: var(--primary-color);
        }
        .otp-digit:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }
        .otp-digit.filled {
            border-color: var(--primary-color);
            background: rgba(99,102,241,0.08);
        }
        .timer-wrap {
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }
        .timer-wrap span {
            color: var(--primary-color);
            font-weight: 700;
        }
        .resend-link {
            display: none;
            text-align: center;
            margin-top: 0.5rem;
        }
        .resend-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .resend-link a:hover { text-decoration: underline; }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.85rem;
            margin-top: 1.5rem;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary-color); }
        .back-link svg { width: 16px; height: 16px; }
        /* dev-otp-notice removed — using real email via Gmail SMTP */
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
                <i data-lucide="shield-check"></i>
            </div>
            <h2>Verify OTP</h2>
            <p class="subtitle">
                OTP sent to <span class="email-highlight"><?php echo htmlspecialchars($email); ?></span>
            </p>

            <div class="step-badge">
                <i data-lucide="circle-dot"></i>
                Step 2 of 3 — Enter OTP
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" id="errorAlert">
                    <i data-lucide="alert-circle" style="width:16px;height:16px;display:inline;"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php
endif; ?>

            <?php
// Clear any leftover dev_otp session variable
if (isset($_SESSION['dev_otp']))
    unset($_SESSION['dev_otp']);
?>

            <form method="POST" id="otpForm">
                <!-- Hidden aggregated OTP field -->
                <input type="hidden" name="otp" id="otpHidden">

                <div class="otp-input-wrapper">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d1">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d2">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d3">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d4">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d5">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d6">
                </div>

                <div class="timer-wrap">
                    OTP expires in <span id="timerDisplay">10:00</span>
                </div>

                <div class="resend-link" id="resendWrap">
                    <a href="forgot_password.php">Resend OTP</a>
                </div>

                <button type="submit" class="login-btn" style="margin-top:1.5rem;" id="verifyBtn">
                    <i data-lucide="check-circle"></i>
                    Verify OTP
                </button>
            </form>

            <div style="text-align:center;">
                <a href="forgot_password.php" class="back-link">
                    <i data-lucide="arrow-left"></i>
                    Use different email
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Theme Toggle
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const h = document.documentElement;
                const t = h.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                h.setAttribute('data-theme', t);
                localStorage.setItem('theme', t);
            });
        }

        // OTP digit auto-advance
        const digits = ['d1','d2','d3','d4','d5','d6'].map(id => document.getElementById(id));
        digits.forEach((input, idx) => {
            input.addEventListener('input', e => {
                const val = e.target.value.replace(/\D/g,'');
                e.target.value = val;
                if (val) {
                    e.target.classList.add('filled');
                    if (idx < 5) digits[idx+1].focus();
                } else {
                    e.target.classList.remove('filled');
                }
                updateHidden();
            });
            input.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !input.value && idx > 0) {
                    digits[idx-1].focus();
                    digits[idx-1].value = '';
                    digits[idx-1].classList.remove('filled');
                    updateHidden();
                }
                if (e.key === 'ArrowLeft' && idx > 0) digits[idx-1].focus();
                if (e.key === 'ArrowRight' && idx < 5) digits[idx+1].focus();
            });
            // Handle paste
            input.addEventListener('paste', e => {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g,'').slice(0,6);
                pasted.split('').forEach((ch, i) => {
                    if (digits[i]) {
                        digits[i].value = ch;
                        digits[i].classList.add('filled');
                    }
                });
                updateHidden();
                const next = Math.min(pasted.length, 5);
                digits[next].focus();
            });
        });
        digits[0].focus();

        function updateHidden() {
            document.getElementById('otpHidden').value = digits.map(d => d.value).join('');
        }

        // Form submit validation
        document.getElementById('otpForm').addEventListener('submit', e => {
            updateHidden();
            const otp = document.getElementById('otpHidden').value;
            if (otp.length !== 6) {
                e.preventDefault();
                alert('Please enter the complete 6-digit OTP.');
            }
        });

        // Countdown timer — 10 minutes
        let seconds = 600;
        const timerEl = document.getElementById('timerDisplay');
        const resendWrap = document.getElementById('resendWrap');
        const countdown = setInterval(() => {
            seconds--;
            if (seconds <= 0) {
                clearInterval(countdown);
                timerEl.textContent = '00:00';
                timerEl.style.color = '#ef4444';
                resendWrap.style.display = 'block';
                document.getElementById('verifyBtn').disabled = true;
                document.getElementById('verifyBtn').style.opacity = '0.5';
            } else {
                const m = Math.floor(seconds / 60);
                const s = seconds % 60;
                timerEl.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
                if (seconds <= 60) timerEl.style.color = '#ef4444';
            }
        }, 1000);
    </script>
</body>
</html>
