<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập — Hệ thống Quản lý Hồ sơ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ===== ROOT VARIABLES ===== */
        :root {
            --primary: #007cfc;
            --primary-dark: #0063cc;
            --primary-light: #4da3ff;
            --primary-subtle: #e6f2ff;
            --deep: #0b2a4a;
            --ink: #0b202f;
            --ink-soft: #3a4e62;
            --paper: #f7faff;
            --card-bg: #ffffff;
            --border: #dde6ef;
            --shadow-lg: 0 24px 60px rgba(0, 124, 252, 0.16);
            --radius: 12px;
            --radius-lg: 20px;
            --ease: 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* ===== KHÔNG ĐỤNG VÀO BODY – DÙNG CLASS .login-page ===== */
        .login-page {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--paper);
            color: var(--ink);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }

        .login-page a {
            text-decoration: none;
            color: inherit;
        }

        .login-page h1,
        .login-page h2,
        .login-page h3 {
            font-family: 'Fraunces', Georgia, serif;
            letter-spacing: -0.02em;
        }

        /* ===== LOGIN CONTAINER ===== */
        .login-container {
            max-width: 1100px;
            width: 100%;
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 580px;
        }

        /* ===== LEFT – CHỈ CÒN ẢNH, KHÔNG CÓ CHỮ ===== */
        .login-image {
            position: relative;
            background: linear-gradient(145deg, var(--deep), #0a3a5a);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0.55;
        }

        /* ===== RIGHT – FORM SIDE ===== */
        .login-form {
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .login-form .form-header {
            margin-bottom: 32px;
        }

        .login-form .form-header .logo-small {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .login-form .form-header .logo-small img {
            height: 36px;
            width: 36px;
            border-radius: 50%;
            background: var(--primary-subtle);
            padding: 4px;
        }

        .login-form .form-header .logo-small span {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--deep);
        }

        .login-form .form-header h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--ink);
        }

        .login-form .form-header p {
            font-size: 0.9rem;
            color: var(--ink-soft);
            margin-top: 2px;
        }

        /* Form inputs */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 6px;
        }

        .form-group label i {
            color: var(--primary);
            margin-right: 6px;
            width: 16px;
        }

        .form-group .input-wrap {
            position: relative;
        }

        .form-group .input-wrap input {
            width: 100%;
            padding: 12px 16px;
            padding-right: 44px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            background: var(--paper);
            color: var(--ink);
            transition: all var(--ease);
            outline: none;
        }

        .form-group .input-wrap input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 124, 252, 0.08);
            background: #ffffff;
        }

        .form-group .input-wrap input::placeholder {
            color: #a0b8c9;
        }

        .form-group .input-wrap .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0b8c9;
            cursor: pointer;
            font-size: 0.95rem;
            transition: color var(--ease);
        }

        .form-group .input-wrap .toggle-pass:hover {
            color: var(--primary);
        }

        /* Options row */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .form-options .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: var(--ink-soft);
            cursor: pointer;
        }

        .form-options .remember input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
            border-radius: 4px;
            cursor: pointer;
        }

        .form-options .forgot-link {
            font-size: 0.85rem;
            color: var(--primary);
            font-weight: 500;
            transition: color var(--ease);
        }

        .form-options .forgot-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Login button */
        .btn-login-submit {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all var(--ease);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login-submit i {
            transition: transform var(--ease);
        }

        .btn-login-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0, 124, 252, 0.30);
        }

        .btn-login-submit:hover i {
            transform: translateX(4px);
        }

        /* Link quay lại trang chủ */
        .form-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--ink-soft);
        }

        .form-footer .back-link {
            color: var(--primary);
            font-weight: 500;
            transition: color var(--ease);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .form-footer .back-link:hover {
            color: var(--primary-dark);
        }

        .form-footer .back-link i {
            font-size: 0.8rem;
            transition: transform var(--ease);
        }

        .form-footer .back-link:hover i {
            transform: translateX(-4px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .login-container {
                grid-template-columns: 1fr 1fr;
                min-height: 500px;
            }
            .login-form {
                padding: 36px 30px;
            }
        }

        @media (max-width: 768px) {
            .login-page {
                padding: 12px;
            }
            .login-container {
                grid-template-columns: 1fr;
                min-height: auto;
                border-radius: var(--radius);
            }
            .login-image {
                min-height: 200px;
            }
            .login-form {
                padding: 30px 24px;
            }
            .login-form .form-header h3 {
                font-size: 1.5rem;
            }
            .form-options {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .login-image {
                min-height: 140px;
            }
            .login-form {
                padding: 24px 18px;
            }
            .login-form .form-header h3 {
                font-size: 1.2rem;
            }
            .form-group .input-wrap input {
                padding: 10px 14px;
                padding-right: 38px;
                font-size: 0.9rem;
            }
            .btn-login-submit {
                padding: 12px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- ===== TOÀN BỘ LOGIN NẰM TRONG CLASS .login-page ===== -->
    <div class="login-page">
        <div class="login-container">
            <!-- LEFT: CHỈ CÒN ẢNH, KHÔNG CÓ CHỮ -->
            <div class="login-image">
                <img src="../images/banner-login.jpg" alt="Login" />
            </div>

            <!-- RIGHT: LOGIN FORM -->
            <div class="login-form">
                <div class="form-header">
                    <div class="logo-small">
                        <img src="../images/logo.png" alt="Logo" />
                        <span>Fit-TDC</span>
                    </div>
                    <h3>Đăng nhập</h3>
                    <p>Nhập thông tin tài khoản để tiếp tục</p>
                </div>

                <form>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Tên đăng nhập</label>
                        <div class="input-wrap">
                            <input type="text" placeholder="Nhập tên đăng nhập hoặc email" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-lock"></i> Mật khẩu</label>
                        <div class="input-wrap">
                            <input type="password" id="password" placeholder="Nhập mật khẩu" />
                            <button type="button" class="toggle-pass" id="togglePass">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember">
                            <input type="checkbox" checked />
                            Ghi nhớ tôi
                        </label>
                        <a href="#" class="forgot-link">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" class="btn-login-submit">
                        Đăng nhập <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="form-footer">
                    <a href="#" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TOGGLE PASSWORD SCRIPT ===== -->
    <script>
        const toggleBtn = document.getElementById('togglePass');
        const passwordInput = document.getElementById('password');

        toggleBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>