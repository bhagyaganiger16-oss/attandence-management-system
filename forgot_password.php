<?php
require_once 'includes/config.php';

// ============================================================
//  📧 GMAIL SMTP CONFIG — Fill in YOUR details below
// ============================================================
define('SMTP_FROM_EMAIL', 'hipparagikartikhipparagi@gmail.com'); // ← Your Gmail address
define('SMTP_APP_PASSWORD', 'qvor qryl ufqm fomu'); // ← Your Gmail App Password (16 chars)
define('SMTP_FROM_NAME', 'AttendX System');
// ============================================================

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: {$_SESSION['role']}/dashboard.php");
    exit();
}

/**
 * Send OTP email using Gmail SMTP (TLS, port 587) with App Password.
 * Returns true on success, false on failure.
 */
function sendOtpMail($toEmail, $toName, $otp)
{
    $host = 'ssl://smtp.gmail.com';
    $port = 465;
    $from = SMTP_FROM_EMAIL;
    $fromName = SMTP_FROM_NAME;
    $pass = SMTP_APP_PASSWORD;

    $subject = "AttendX - Your Password Reset OTP";

    // Premium HTML Email Template
    $body = "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <style>
            body { font-family: 'Inter', system-ui, -apple-system, sans-serif; background-color: #f8fafc; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
            .container { max-width: 600px; margin: 40px auto; padding: 20px; }
            .card { background: #ffffff; border-radius: 24px; padding: 48px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05); border: 1px solid #f1f5f9; }
            .logo { width: 48px; height: 48px; background: linear-gradient(135deg, #6366f1, #a855f7); border-radius: 12px; margin: 0 auto 32px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 24px; }
            h1 { color: #1e293b; font-size: 24px; font-weight: 800; text-align: center; margin: 0 0 12px; letter-spacing: -0.025em; }
            p { color: #64748b; font-size: 16px; line-height: 1.6; text-align: center; margin: 0 0 32px; }
            .otp-container { background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 16px; padding: 32px; text-align: center; margin-bottom: 32px; }
            .otp-code { font-family: 'JetBrains Mono', monospace; font-size: 40px; font-weight: 800; color: #6366f1; letter-spacing: 0.2em; margin: 0; }
            .footer { text-align: center; color: #94a3b8; font-size: 14px; margin-top: 32px; }
            .warning { font-size: 13px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 24px; margin-top: 24px; }
            .btn { display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #10b981, #059669); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 16px; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='card'>
                <div class='logo'>A</div>
                <h1>Security Verification</h1>
                <p>Hello $toName,<br>Use the code below to securely reset your password. This code is valid for <strong>10 minutes</strong>.</p>
                <div class='otp-container'>
                    <div class='otp-code'>$otp</div>
                </div>
                <div style='text-align: center;'>
                    <p style='margin-bottom: 32px;'>If you didn't request this, you can safely ignore this email.</p>
                </div>
                <div class='warning'>
                    For security reasons, do not share this code with anyone. AttendX staff will never ask for your password or OTP.
                </div>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " AttendX System. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>";

    $socket = @fsockopen($host, $port, $errno, $errstr, 10);
    if (!$socket)
        return "Connection failed: $errstr ($errno)";

    $read = function ($s) {
        return fgets($s, 515);
    };
    $send = function ($s, $cmd) {
        fwrite($s, $cmd . "\r\n");
        return fgets($s, 515);
    };

    $read($socket); // 220 greeting

    $send($socket, "EHLO localhost");
    // Read multi-line EHLO response
    do {
        $line = fgets($socket, 515);
    } while (substr($line, 3, 1) === '-');

    // AUTH LOGIN
    $send($socket, "AUTH LOGIN");
    $send($socket, base64_encode($from));
    $clean_pass = str_replace(' ', '', $pass);
    $resp = $send($socket, base64_encode($clean_pass));
    if (substr($resp, 0, 3) !== '235') {
        fclose($socket);
        return "Authentication rejected. App Password may be wrong.";
    }

    $send($socket, "MAIL FROM:<$from>");
    $send($socket, "RCPT TO:<$toEmail>");
    $send($socket, "DATA");

    $headers = "From: $fromName <$from>\r\n";
    $headers .= "To: $toName <$toEmail>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: AttendX/1.0\r\n";

    $resp = $send($socket, $headers . "\r\n" . $body . "\r\n.");
    $send($socket, "QUIT");
    fclose($socket);

    if (substr($resp, 0, 3) === '250') {
        return true;
    }
    return "Mail command rejected by server: " . trim($resp);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    else {
        // Check if email exists in users table
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email FROM users WHERE email = ? AND status = 'active'");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user) {
            // Invalidate any existing OTPs for this email
            $del = mysqli_prepare($conn, "UPDATE password_resets SET used = 1 WHERE email = ? AND used = 0");
            mysqli_stmt_bind_param($del, "s", $email);
            mysqli_stmt_execute($del);

            // Generate 6-digit OTP
            $otp = sprintf('%06d', random_int(100000, 999999));

            // Store OTP in DB (using MySQL NOW to prevent timezone mismatches)
            $ins = mysqli_prepare($conn, "INSERT INTO password_resets (email, otp, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))");
            mysqli_stmt_bind_param($ins, "ss", $email, $otp);
            mysqli_stmt_execute($ins);

            // Store email in session for next step
            $_SESSION['otp_email'] = $email;

            // Try sending via Gmail SMTP
            $mail_sent_result = sendOtpMail($email, $user['full_name'], $otp);

            if ($mail_sent_result === true) {
                // Successfully sent, proceed to verification
                header("Location: verify_otp.php");
                exit();
            }
            else {
                // Delete the OTP we just created since we couldn't send it
                $del2 = mysqli_prepare($conn, "DELETE FROM password_resets WHERE email = ? AND otp = ?");
                mysqli_stmt_bind_param($del2, "ss", $email, $otp);
                mysqli_stmt_execute($del2);

                // Unset session
                unset($_SESSION['otp_email']);
                // Use the returned error message from the function
                $error = "Failed to send OTP email. Error: " . $mail_sent_result;
            }
        }
        else {
            $error = "No active account found with this email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — AttendX</title>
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
                <i data-lucide="lock-keyhole"></i>
            </div>
            <h2>Forgot Password?</h2>
            <p class="subtitle">Enter your registered email to receive an OTP</p>

            <div class="step-badge">
                <i data-lucide="circle-dot"></i>
                Step 1 of 3 — Enter Email
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php
endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php
endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Gmail / Email Address</label>
                    <div class="input-group">
                        <i data-lucide="mail" class="input-icon"></i>
                        <input type="email" name="email" class="form-control"
                               placeholder="Enter your registered email"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               required autofocus>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <i data-lucide="send"></i>
                    Send OTP
                </button>
            </form>

            <div style="text-align:center;">
                <a href="index.php" class="back-link">
                    <i data-lucide="arrow-left"></i>
                    Back to Login
                </a>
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
    </script>
</body>
</html>
