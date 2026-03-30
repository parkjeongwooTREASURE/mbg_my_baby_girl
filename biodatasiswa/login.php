<?php
/**
 * =============================================
 * FILE: login.php - MILKY BROWN VERSION
 * =============================================
 */

require_once 'koneksi.php';
require_once 'session.php';

if (isLoggedIn()) {
    if($_SESSION['role'] == 'admin'){
        header("Location: dashboard.php");
    } else{
        header("Location: dashboard.php");
    }

    exit();
}

$error = '';
//verif admin//
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM pengguna WHERE username = '$username' AND password = '$password'";
    $result = query($sql);
    
    if ($result && countRows($result) == 1) {
        $admin = fetch($result);
        setSession('admin_id', $admin['id']);
        setSession('username', $admin['username']);
        setSession('nama_lengkap', $admin['nama_lengkap']);
        setSession('email', $admin['email']);
        header("Location: dashboard.php");
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}

//verif user//
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape($_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM pengguna WHERE username = '$username' AND password = '$password'";
    $result = query($sql);
    
    if ($result && countRows($result) == 1) {
        $user = fetch($result);
        setSession('user_id', $user['id']);
        setSession('username', $user['username']);
        setSession('nama_lengkap', $user['nama_lengkap']);
        setSession('email', $user['email']);
        header("Location: dashboard.php");
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Biodata Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --sky-deep: #7EC8E0;
            --sky-medium: #8FD4E8;
            --sky-soft: #B0E0F0;
            --sky-light: #C9E9F5;
            --sky-pale: #E0F2FA;
            --sky-mist: #F0F9FF;
            --ocean-dark: #3A7B8C;
            --ocean-deep: #2C5F6E;
            --sky-breeze: #D4F1F9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #7EC8E0 0%, #B0E0F0 50%, #9AD4E8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 20px;
            color: var(--ocean-dark);
        }

        .login-container {
            max-width: 420px;
            width: 100%;
            animation: slideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateY(30px) scale(0.98); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 45px 40px;
            border-radius: 24px;
            box-shadow: 
                0 20px 60px rgba(58, 123, 140, 0.15),
                0 8px 24px rgba(58, 123, 140, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, 
                #7EC8E0, 
                #8FD4E8, 
                #3A7B8C,
                #8FD4E8,
                #7EC8E0);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-container {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--sky-pale), var(--sky-soft));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 
                0 8px 20px rgba(58, 123, 140, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border: 2px solid rgba(255, 255, 255, 0.9);
            position: relative;
        }

        .logo-container::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .logo-container i {
            font-size: 42px;
            color: var(--ocean-dark);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .login-title {
            color: var(--ocean-dark);
            margin: 0 0 10px 0;
            font-weight: 700;
            font-size: 1.9rem;
            letter-spacing: -0.5px;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
        }

        .login-subtitle {
            color: var(--ocean-dark);
            font-size: 1rem;
            margin: 0;
            font-weight: 500;
            letter-spacing: 0.3px;
            opacity: 0.8;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 2px solid var(--sky-soft);
            border-radius: 14px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: var(--sky-mist);
            color: var(--ocean-dark);
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .form-control:hover {
            border-color: var(--sky-medium);
            background-color: white;
            box-shadow: 0 4px 12px rgba(58, 123, 140, 0.1);
        }

        .form-control:focus {
            border-color: var(--sky-deep);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(126, 200, 224, 0.25);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ocean-dark);
            font-size: 1.1rem;
            transition: color 0.3s;
            z-index: 2;
            opacity: 0.7;
        }

        .form-control:focus + .input-icon {
            color: var(--sky-deep);
            opacity: 1;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--ocean-dark);
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2;
            opacity: 0.7;
        }

        .password-toggle:hover {
            color: var(--sky-deep);
            background-color: rgba(126, 200, 224, 0.15);
            opacity: 1;
        }

        .btn-login {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--ocean-dark), var(--sky-deep));
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(58, 123, 140, 0.3);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.2), 
                transparent);
            transition: 0.5s;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--ocean-deep), var(--sky-medium));
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(58, 123, 140, 0.4);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            padding: 18px 20px;
            border-radius: 14px;
            margin-bottom: 30px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            animation: fadeIn 0.4s ease-out;
            border-left: 4px solid transparent;
            backdrop-filter: blur(5px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .alert-danger {
            background-color: rgba(239, 154, 154, 0.15);
            color: #C62828;
            border-left-color: #C62828;
            border: 1px solid rgba(198, 40, 40, 0.2);
        }

        .alert-info {
            background-color: rgba(126, 200, 224, 0.12);
            color: var(--ocean-dark);
            border-left-color: var(--sky-deep);
            margin-top: 35px;
            padding: 22px;
            border: 1px solid rgba(58, 123, 140, 0.2);
        }

        .demo-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .demo-title {
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--ocean-dark);
            letter-spacing: 0.5px;
        }

        .demo-badge {
            background: var(--sky-deep);
            color: white;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .demo-credentials {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .credential-item {
            background: rgba(255, 255, 255, 0.85);
            padding: 16px;
            border-radius: 12px;
            border: 1px solid var(--sky-soft);
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .credential-item:hover {
            border-color: var(--sky-deep);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(58, 123, 140, 0.15);
            background: white;
        }

        .credential-label {
            font-size: 0.85rem;
            color: var(--ocean-dark);
            margin-bottom: 6px;
            font-weight: 600;
            letter-spacing: 0.5px;
            opacity: 0.8;
        }

        .credential-value {
            font-family: 'JetBrains Mono', 'Cascadia Code', monospace;
            font-size: 0.95rem;
            color: var(--ocean-deep);
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .copyright {
            text-align: center;
            margin-top: 35px;
            color: rgba(58, 123, 140, 0.8);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.3px;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid rgba(126, 200, 224, 0.4);
        }

        .forgot-link {
            color: var(--ocean-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            letter-spacing: 0.3px;
            opacity: 0.8;
        }

        .forgot-link:hover {
            color: var(--sky-deep);
            text-decoration: underline;
            opacity: 1;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 35px 28px;
                border-radius: 20px;
            }
            
            .logo-container {
                width: 80px;
                height: 80px;
            }
            
            .logo-container i {
                font-size: 38px;
            }
            
            .login-title {
                font-size: 1.7rem;
            }
            
            .demo-credentials {
                grid-template-columns: 1fr;
            }
            
            .form-control {
                padding: 15px 20px 15px 50px;
            }
        }

        /* Cloud pattern background */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 15% 40%, rgba(126, 200, 224, 0.15) 4px, transparent 4px),
                radial-gradient(circle at 85% 65%, rgba(58, 123, 140, 0.12) 5px, transparent 5px),
                radial-gradient(circle at 45% 85%, rgba(126, 200, 224, 0.1) 3px, transparent 3px);
            background-size: 100px 100px;
            pointer-events: none;
            z-index: -1;
            opacity: 0.5;
        }

        /* Cloud steam animation (like floating clouds) */
        .coffee-steam {
            position: absolute;
            width: 80px;
            height: 80px;
            background: radial-gradient(ellipse at center, 
                rgba(126, 200, 224, 0.3) 0%, 
                rgba(143, 212, 232, 0.2) 30%, 
                rgba(126, 200, 224, 0) 70%);
            border-radius: 40% 40% 40% 40%;
            opacity: 0;
            animation: steam 4s infinite ease-in-out;
        }

        .steam-1 {
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            animation-delay: 0.5s;
        }

        .steam-2 {
            top: -50px;
            left: 45%;
            transform: translateX(-50%);
            animation-delay: 1s;
        }

        .steam-3 {
            top: -60px;
            left: 55%;
            transform: translateX(-50%);
            animation-delay: 1.5s;
        }

        @keyframes steam {
            0% {
                transform: translateX(-50%) translateY(0) scale(0.8);
                opacity: 0;
            }
            20% {
                opacity: 0.6;
            }
            50% {
                transform: translateX(-50%) translateY(-20px) scale(1);
                opacity: 0.3;
            }
            80% {
                opacity: 0.15;
            }
            100% {
                transform: translateX(-50%) translateY(-40px) scale(1.2);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Background pattern -->
    <div class="bg-pattern"></div>

    <div class="login-container">
        <div class="login-card">
            <!-- Cloud steam animation -->
            <div class="coffee-steam steam-1"></div>
            <div class="coffee-steam steam-2"></div>
            <div class="coffee-steam steam-3"></div>

            <div class="login-header">
                <i class="fas fa-users" style="font-size : 30px; color: #3A7B8C;"></i><h1 class="login-title">Biodata Siswa</h1>
                <!--<p class="login-subtitle">BIODATA SISWA• Admin Portal</p>-->
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle fa-lg"></i>
                    <div>
                        <strong style="display: block; margin-bottom: 4px; color: #C62828;">Login Gagal</strong>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" id="loginForm">
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" 
                               name="username" 
                               id="username" 
                               class="form-control" 
                               placeholder="Username"
                               required 
                               autofocus
                               autocomplete="username"
                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" 
                               name="password" 
                               id="password" 
                               class="form-control" 
                               placeholder="Password"
                               required
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    <span class="btn-text">Log in</span>
                </button>
            </form>

            <!--<div class="form-footer">
                <a href="#" class="forgot-link">
                    <i class="fas fa-question-circle"></i>
                    Lupa password? Hubungi Administrator
                </a>
            </div>-->

            <div class="alert alert-info">
                <div class="demo-header">
                </div>
                <div class="demo-credentials">
                    <div class="credential-item">
                        <div class="credential-label">USERNAME</div>
                        <div class="credential-value">admin</div>
                    </div>
                    <div class="credential-item">
                        <div class="credential-label">PASSWORD</div>
                        <div class="credential-value">admin123</div>
                    </div>

                     <div class="credential-item">
                        <div class="credential-label">USERNAME</div>
                        <div class="credential-value">user</div>
                    </div>
                    <div class="credential-item">
                        <div class="credential-label">PASSWORD</div>
                        <div class="credential-value">user123</div>
                    </div>
                </div>
            </div>
        </div>

        <!--<div class="copyright">
            &copy; <?php echo date('Y'); ?> Sistem Manajemen Siswa • v1.0
        </div>-->
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const passwordIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
                togglePassword.setAttribute('aria-label', 'Sembunyikan password');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
                togglePassword.setAttribute('aria-label', 'Tampilkan password');
            }
        });

        // Form validation dengan visual feedback
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');

        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            // Reset error states
            document.getElementById('username').style.borderColor = '';
            document.getElementById('password').style.borderColor = '';
            
            // Validation
            if (!username) {
                document.getElementById('username').style.borderColor = '#C62828';
                isValid = false;
            }
            
            if (!password) {
                document.getElementById('password').style.borderColor = '#C62828';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                // Focus pada field pertama yang error
                if (!username) {
                    document.getElementById('username').focus();
                } else {
                    document.getElementById('password').focus();
                }
            }
        });

        // Real-time validation feedback
        const usernameInput = document.getElementById('username');
        const passwordInputField = document.getElementById('password');

        usernameInput.addEventListener('input', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#7EC8E0';
            } else {
                this.style.borderColor = '';
            }
        });

        passwordInputField.addEventListener('input', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#7EC8E0';
            } else {
                this.style.borderColor = '';
            }
        });

        // Enter key navigation
        usernameInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                e.preventDefault();
                passwordInputField.focus();
            }
        });

        passwordInputField.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim() && usernameInput.value.trim()) {
                // Trigger form submit
                loginForm.requestSubmit();
            }
        });

        // Add focus effects
        [usernameInput, passwordInputField].forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 8px 20px rgba(58, 123, 140, 0.2)';
            });
            
            input.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '';
            });
        });

        // Auto focus on username field
        usernameInput.focus();

        // Add sky icon animation on hover
        const logoIcon = document.querySelector('.logo-container i');
        if(logoIcon) {
            logoIcon.addEventListener('mouseenter', function() {
                this.style.transform = 'rotate(5deg) scale(1.05)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            logoIcon.addEventListener('mouseleave', function() {
                this.style.transform = 'rotate(0deg) scale(1)';
            });
        }
    </script>
</body>
</html>