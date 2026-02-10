<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KASIR FAIQ - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(-45deg, #e6f7ff, #d7f0ff, #bfe9ff, #eaf8ff);
            background-size: 400% 400%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: gradientShift 12s ease infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .login-card-3d {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: linear-gradient(135deg, rgba(30, 30, 60, 0.7) 0%, rgba(40, 20, 60, 0.6) 100%);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            padding: 60px 45px;
            box-shadow: 0 0 60px rgba(147, 51, 234, 0.3), 0 20px 60px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 255, 255, 0.1);
            animation: cardSlideIn 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            position: relative;
        }

        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .logo-3d {
            width: 110px;
            height: 110px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #a8dfff 0%, #60a5fa 60%, #3b82f6 100%);
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: 0 6px 30px rgba(96, 165, 250, 0.18);
            animation: logoPulse 3s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 6px 30px rgba(96, 165, 250, 0.12);
            }
            50% {
                transform: scale(1.03);
                box-shadow: 0 10px 40px rgba(96, 165, 250, 0.16);
            }
        }

        .title-3d {
            text-align: center;
            margin-bottom: 40px;
        }

        .title-3d h2 {
            font-size: 2.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff 0%, #cfeeff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        .title-3d p {
            font-size: 0.95rem;
            color: #ffffff;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .alert-3d {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.1) 100%);
            border: 1.5px solid rgba(239, 68, 68, 0.4);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 30px;
            color: #fca5a5;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.5s ease;
            backdrop-filter: blur(10px);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group-3d {
            margin-bottom: 28px;
        }

        .form-label-3d {
            display: block;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #c4b5fd;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .input-container-3d {
            position: relative;
        }

        .input-icon-3d {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #2563eb;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .input-3d {
            width: 100%;
            padding: 16px 16px 16px 50px;
            font-size: 0.95rem;
            font-weight: 500;
            border: 1.5px solid rgba(37, 99, 235, 0.12);
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(255,255,255,0.85), rgba(240,250,255,0.9));
            color: #0c2340;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .input-3d::placeholder {
            color: #6b9bd6;
            opacity: 0.7;
        }

        .input-3d:focus {
            outline: none;
            border-color: #60a5fa;
            background: linear-gradient(135deg, rgba(255,255,255,0.98), rgba(245,255,255,0.95));
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.12), 0 0 20px rgba(96, 165, 250, 0.12);
            transform: translateY(-2px);
        }

        .input-3d:focus + .input-icon-3d {
            transform: translateY(-50%) scale(1.2);
            color: #60a5fa;
        }

        .toggle-password-3d {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #2563eb;
            font-size: 1rem;
            transition: all 0.3s ease;
            z-index: 2;
            opacity: 0.7;
        }

        .toggle-password-3d:hover {
            color: #60a5fa;
            opacity: 1;
            transform: translateY(-50%) scale(1.15);
        }

        .btn-3d {
            width: 100%;
            padding: 16px;
            font-size: 0.95rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: white;
            background: linear-gradient(135deg, #60a5fa 0%, #0284c7 100%);
            background-size: 200% 200%;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 12px 30px hsla(200, 98%, 62%, 0.18);
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            margin-top: 20px;
        }

        .btn-3d:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(2, 132, 199, 0.22);
            background-position: 200% center;
        }

        .btn-3d:active {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(2, 132, 199, 0.14);
        }

        .btn-3d span {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .footer-3d {
            text-align: center;
            margin-top: 30px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #ffffff; /* make footer text white */
            opacity: 0.95;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .login-card-3d {
                padding: 45px 30px;
                border-radius: 20px;
            }
            .title-3d h2 {
                font-size: 2rem;
            }
            .logo-3d {
                width: 95px;
                height: 95px;
                font-size: 2.5rem;
                margin-bottom: 20px;
            }
            .form-input {
                padding: 14px 14px 14px 45px;
                font-size: 0.9rem;
            }
            .btn-3d {
                padding: 14px;
                font-size: 0.85rem;
                margin-top: 16px;
            }
        }
        /* Disable logo animation on desktop to keep logo static on larger screens */
        @media (min-width: 768px) {
            .logo-3d {
                animation: none !important;
                transform: none !important;
                box-shadow: 0 6px 30px rgba(96, 165, 250, 0.12);
            }
        }
    </style>
</head>
<body>
    <!-- Decorative background removed (simpler sky theme) -->

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-card-3d">
            <!-- Header -->
            <div class="title-3d">
                <div class="logo-3d">
                    <i class="fas fa-cash-register"></i>
                </div>
                <h2>KASIR FAIQ</h2>
                <p>Sistem Manajemen Penjualan Modern</p>
            </div>

            <!-- Error Message -->
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                <div class="alert-3d">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Username atau Password tidak sesuai</span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="auth.php" method="POST">
                <div class="form-group-3d">
                    <label class="form-label-3d">Username</label>
                    <div class="input-container-3d">
                        <i class="input-icon-3d fas fa-user"></i>
                        <input type="text" name="username" class="input-3d" placeholder="Masukkan username Anda" required autocomplete="off">
                    </div>
                </div>

                <div class="form-group-3d">
                    <label class="form-label-3d">Password</label>
                    <div class="input-container-3d">
                        <i class="input-icon-3d fas fa-lock"></i>
                        <input type="password" id="passwordField" name="password" class="input-3d" placeholder="Masukkan password Anda" required>
                        <i class="toggle-password-3d fas fa-eye" id="togglePwd" onclick="togglePasswordVisibility()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-3d">
                    <span>
                        <i class="fas fa-arrow-right"></i>
                        Masuk Sekarang
                    </span>
                </button>
            </form>

            <!-- Footer -->
            <div class="footer-3d">
                © 2026 KASIR FAIQ
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('passwordField');
            const toggleIcon = document.getElementById('togglePwd');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>