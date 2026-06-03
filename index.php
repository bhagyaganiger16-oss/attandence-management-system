<?php
require_once 'includes/config.php';

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    header("Location: $role/dashboard.php");
    exit();
}

// Show reset success
$reset_success = isset($_GET['reset']) && $_GET['reset'] === 'success';

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_id = sanitize_input($_POST['login_id']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE (username = ? OR email = ?)");
    mysqli_stmt_bind_param($stmt, "ss", $login_id, $login_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if ($user['status'] !== 'active') {
            $error = "Your account is pending admin approval or has been deactivated.";
        }
        elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];

            logAction($user['id'], "User logged in");

            header("Location: {$user['role']}/dashboard.php");
            exit();
        }
        else {
            $error = "Invalid credentials!";
        }
    }
    else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — AttendX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Theme initialization - run before body to prevent flash
        (function() {
            try {
                const savedTheme = localStorage.getItem('theme') || 'dark';
                document.documentElement.setAttribute('data-theme', savedTheme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body>
    <button id="themeToggle" class="btn btn-ghost" title="Toggle Theme" style="position: fixed; top: 1.5rem; right: 1.5rem; z-index: 1000; padding: 0.5rem; display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 12px; background: var(--bg-card); border: 1px solid var(--border-color); box-shadow: var(--shadow-md);">
        <i data-lucide="moon" class="theme-icon-dark"></i>
        <i data-lucide="sun" class="theme-icon-light"></i>
    </button>
    <div class="login-page splash-active" id="loginPage">
        <!-- Left Panel: Branding -->
        <div class="login-left">
            <div class="login-particles">
                <div class="particle" style="left:10%;animation-delay:0s;animation-duration:12s;"></div>
                <div class="particle" style="left:25%;animation-delay:2s;animation-duration:14s;"></div>
                <div class="particle" style="left:40%;animation-delay:4s;animation-duration:10s;"></div>
                <div class="particle" style="left:55%;animation-delay:1s;animation-duration:16s;"></div>
                <div class="particle" style="left:70%;animation-delay:3s;animation-duration:11s;"></div>
                <div class="particle" style="left:85%;animation-delay:5s;animation-duration:13s;"></div>
                <div class="particle" style="left:15%;animation-delay:6s;animation-duration:15s;"></div>
                <div class="particle" style="left:60%;animation-delay:7s;animation-duration:9s;"></div>
            </div>
            <div class="login-brand">
                <div class="login-brand-icon">
                    <i data-lucide="graduation-cap"></i>
                </div>
                <h1>AttendX</h1>
                <p> Attendance Management System </p>
                <div class="splash-action">
                    <button id="startBtn" class="start-btn">
                        Get Started
                        <i data-lucide="arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Panel: Login Form -->
        <div class="login-right">
            <div class="login-box">
                <h2>Welcome back</h2>
                <p class="login-subtitle">Sign in to your account to continue</p>

                <?php if ($reset_success): ?>
                    <div class="alert alert-success" style="display:flex;align-items:center;gap:0.5rem;">
                        <i data-lucide="check-circle" style="width:16px;height:16px;"></i>
                        Password reset successfully! You can now sign in with your new password.
                    </div>
                <?php
endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php
endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Email ID / Username</label>
                        <div class="input-group">
                            <i data-lucide="user" class="input-icon"></i>
                            <input type="text" name="login_id" class="form-control" placeholder="Enter your email or username" required autofocus>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" style="display:flex;justify-content:space-between;align-items:center;">
                            Password
                            <a href="forgot_password.php" style="font-size:0.8rem;font-weight:500;color:var(--primary-color);text-decoration:none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">Forgot password?</a>
                        </label>
                        <div class="input-group">
                            <i data-lucide="lock" class="input-icon"></i>
                            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="login-btn">
                        <i data-lucide="log-in"></i>
                        Sign In
                    </button>
                </form>

                <div style="margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--border-color);text-align:center;">
                    <p style="font-size:0.85rem;color:var(--text-secondary);margin:0 0 0.5rem;">Are you a faculty member?</p>
                    <a href="register_faculty.php" style="display:inline-flex;align-items:center;gap:0.4rem;color:var(--primary-color);text-decoration:none;font-weight:600;font-size:0.9rem;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                        <i data-lucide="user-plus" style="width:16px;height:16px;"></i>
                        Register as Faculty
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Theme Toggle Logic
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        if (themeToggle) {
            themeToggle.addEventListener('click', () => {
                const currentTheme = html.getAttribute('data-theme') || 'dark';
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
            });
        }

        // Splash Screen Interaction
        window.addEventListener('DOMContentLoaded', () => {
            const loginPage = document.getElementById('loginPage');
            const startBtn = document.getElementById('startBtn');
            
            if (startBtn) {
                startBtn.addEventListener('click', () => {
                    loginPage.classList.remove('splash-active');
                });
            }
        });
    </script>
</body>
</html>
