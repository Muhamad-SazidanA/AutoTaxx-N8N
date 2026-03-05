<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page - AutoTax</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-AutoTax.png') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('{{ asset('images/LoginBackgroudAutoTax.jpg') }}') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        body::before {
            display: none !important;
        }

        body::after {
            display: none !important;
        }

        /* Split Layout Container */
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
            height: 100vh;
            position: relative;
            z-index: 1;
            padding: 1rem;
            padding-right: 5rem;
        }

        /* Left Side - Illustration/Animation */
        .left-side {
            display: none !important;
        }

        @keyframes patternMove {
            0% {
                background-position: 0 0;
            }

            100% {
                background-position: 60px 60px;
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Floating Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float linear infinite;
        }

        .particle:nth-child(1) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-duration: 25s;
            animation-delay: 0s;
        }

        .particle:nth-child(2) {
            width: 50px;
            height: 50px;
            left: 30%;
            animation-duration: 30s;
            animation-delay: 5s;
        }

        .particle:nth-child(3) {
            width: 100px;
            height: 100px;
            left: 60%;
            animation-duration: 35s;
            animation-delay: 2s;
        }

        .particle:nth-child(4) {
            width: 60px;
            height: 60px;
            left: 80%;
            animation-duration: 28s;
            animation-delay: 7s;
        }

        .particle:nth-child(5) {
            width: 70px;
            height: 70px;
            left: 45%;
            animation-duration: 32s;
            animation-delay: 10s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 0.3;
            }

            90% {
                opacity: 0.3;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .illustration-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 500px;
        }

        .brand-logo {
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .brand-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: iconPulse 3s ease-in-out infinite;
        }

        @keyframes iconPulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.3);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 20px 10px rgba(255, 255, 255, 0);
            }
        }

        .brand-icon svg {
            width: 48px;
            height: 48px;
            color: #ffffff;
            animation: iconRotate 20s linear infinite;
        }

        @keyframes iconRotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .brand-title {
            font-size: 2rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
            line-height: 1.2;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .brand-description {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            max-width: 480px;
            margin: 0 auto;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }

        /* Animated Document Icons */
        .floating-documents {
            margin-top: 3rem;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .doc-card {
            width: 120px;
            height: 140px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1.5rem;
            transition: all 0.3s ease;
            animation: cardFloat 4s ease-in-out infinite;
        }

        .doc-card:nth-child(1) {
            animation-delay: 0s;
        }

        .doc-card:nth-child(2) {
            animation-delay: 1.3s;
        }

        .doc-card:nth-child(3) {
            animation-delay: 2.6s;
        }

        @keyframes cardFloat {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-10px) scale(1.05);
            }
        }

        .doc-card:hover {
            transform: translateY(-5px) scale(1.1);
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .doc-icon {
            width: 40px;
            height: 40px;
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }

        .doc-card:hover .doc-icon {
            color: rgba(255, 255, 255, 1);
            transform: scale(1.2) rotate(5deg);
        }

        .doc-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 600;
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Right Side - Login Form */
        .right-side {
            flex: 0 1 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            width: 100%;
            max-width: 420px;
            margin: 0;
            margin-left: auto;
            margin-right: 3rem;
        }

        .login-container {
            width: 100%;
            max-width: 380px;
            animation: slideInRight 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            z-index: 1;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Login Card in Right Side */
        .login-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 5px 40px rgba(0, 0, 0, 0.16),
                0 5px 30px rgba(0, 0, 0, 0.08),
                0 5px 15px rgba(0, 0, 0, 0.09);
            border: 1px solid rgba(0, 0, 0, 0.08);
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.13),
                0 10px 40px rgba(0, 0, 0, 0.2),
                0 10px 20px rgba(0, 0, 0, 0.15);
        }

        /* Card Body */
        .card-body {
            padding: 1.75rem 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #031C68;
            margin-bottom: 0.375rem;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 0.7rem 0.875rem;
            padding-right: 2.5rem;
            border: 2px solid #e0e7ef;
            border-radius: 10px;
            font-size: 0.875rem;
            color: #1f2937;
            transition: all 0.3s ease;
            background: #e8ecf1;
            font-weight: 500;
        }

        .form-input:hover {
            border-color: #d1dae3;
            background: #dce2e8;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b4f62;
            box-shadow: 0 0 0 3px rgba(59, 79, 98, 0.1);
            background: #e8ecf1;
            transform: scale(1.01);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            pointer-events: none;
        }

        .input-icon svg {
            width: 20px;
            height: 20px;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #031C68;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .error-message {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 0.875rem 1rem;
            border-radius: 12px;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: shake 0.5s ease;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-10px);
            }

            75% {
                transform: translateX(10px);
            }
        }

        .error-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #031C68;
        }

        .remember-me label {
            font-size: 0.8125rem;
            color: #031C68;
            cursor: pointer;
            user-select: none;
            font-weight: 500;
        }

        /* Logo at top of form */
        .form-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-logo img {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

        /* Button Container */
        .button-group {
            display: flex;
            gap: 0.625rem;
            margin-top: 1.25rem;
        }

        .button-group button,
        .button-group a {
            flex: 1;
            padding: 0.7rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #031C68;
        }

        /* Reset Password Button - Outline */
        .reset-button {
            background: transparent;
            color: #031C68;
            border: 2px solid #031C68;
        }

        .reset-button:hover {
            background: #031C68;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(3, 28, 104, 0.3);
        }

        .reset-button:active {
            transform: translateY(0);
        }

        /* Login Button - Filled */
        .login-button {
            background: #031C68;
            color: #ffffff;
            border: 2px solid #031C68;
        }

        .login-button:hover {
            background: #02154d;
            border-color: #02154d;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(3, 28, 104, 0.4);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* Platform description below buttons */
        .platform-description {
            text-align: center;
            margin-top: 1.25rem;
            padding-top: 1.25rem;
            border-top: 1px solid #e5e7eb;
        }

        .platform-description p {
            font-size: 0.6875rem;
            color: #6b7280;
            line-height: 1.4;
            font-weight: 500;
        }

        .login-footer {
            display: none !important;
        }

        .login-footer p {
            font-size: 0.75rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .footer-links {
            margin-top: 0.75rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .footer-links a {
            font-size: 0.75rem;
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #374151;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .login-wrapper {
                flex-direction: column-reverse;
            }

            .left-side {
                flex: 0 0 auto;
                padding: 3rem 2rem;
                min-height: 40vh;
            }

            .right-side {
                flex: 1;
                padding: 3rem 2rem;
            }

            .brand-title {
                font-size: 1.75rem;
            }

            .floating-documents {
                margin-top: 2rem;
                gap: 1rem;
            }

            .doc-card {
                width: 100px;
                height: 120px;
            }
        }

        @media (max-width: 640px) {
            .left-side {
                padding: 2rem 1.5rem;
            }

            .right-side {
                padding: 2rem 1.5rem;
            }

            .brand-title {
                font-size: 1.5rem;
            }

            .brand-description {
                font-size: 0.9rem;
            }

            .login-header h1 {
                font-size: 1.625rem;
            }

            .floating-documents {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <!-- Right Side - Login Form -->
        <div class="right-side">
            <div class="login-container">
                <div class="login-card">
                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="form-logo">
                            <img src="{{ asset('images/AutoTaxLogoOp.png') }}" alt="AutoTax Logo">
                        </div>

                        @if ($errors->any())
                            <div class="error-message">
                                <svg class="error-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ $errors->first() }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-wrapper">
                                    <input type="email" id="email" name="email" class="form-input"
                                        placeholder="Masukkan email Anda" value="{{ old('email') }}" required
                                        autofocus>
                                    <span class="input-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-wrapper">
                                    <input type="password" id="password" name="password" class="form-input"
                                        placeholder="Masukkan password Anda" required>
                                    <button type="button" class="toggle-password" onclick="togglePassword()">
                                        <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="remember-me">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">Ingat saya</label>
                            </div>

                            <div class="button-group">
                                <a href="#" class="reset-button">Reset Password?</a>
                                <button type="submit" class="login-button">Login</button>
                            </div>
                        </form>

                        <div class="platform-description">
                            <p>Platform Terintegrasi Untuk Validasi dan Manajemen Data Faktur Pajak Dengan Teknologi OCR
                                dan Verifikasi Otomatis</p>
                        </div>
                    </div>

                    <!-- Card Footer intentionally removed to keep form only -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML =
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }
    </script>
</body>

</html>
