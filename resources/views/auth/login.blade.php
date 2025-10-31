<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Beautiful Form</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                #fdfbfb 0%,    /* putih soft */
                #ebedff 25%,   /* ungu pastel */
                #e0f7ff 50%,   /* biru pastel */
                #fce7f3 100%   /* pink pastel */
            );
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 900px;   /* landscape card */
    min-height: 400px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    display: grid;
    grid-template-columns: 1.2fr 1fr; /* kiri lebih besar */
    align-items: center;
    overflow: hidden;
}

/* Bagian kiri (gambar / welcome back) */
.login-left {
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #e3eefe, #f9f9ff);
    min-height: 100%;   /* isi penuh tinggi container */
    min-width: 300px;   /* biar nggak mengecil */
    padding: 2rem;
}

/* Bagian kanan (form login) */
.login-right {
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

/* Responsive (hp → jadi 1 kolom) */
@media (max-width: 768px) {
    .login-container {
        grid-template-columns: 1fr;
        max-width: 95%;
    }
}
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #a855f7, #3b82f6, #ec4899);
            border-radius: 24px 24px 0 0;
        }

        .left-section {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    text-align: center;
}

        .welcome-text {
            font-size: 42px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 16px;
        }

        .welcome-subtitle {
            font-size: 18px;
            color: #6b7280;
            font-weight: 400;
            margin-bottom: 30px;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .right-section {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .session-status {
            margin-bottom: 16px;
            padding: 12px;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 8px;
            color: #15803d;
            font-size: 14px;
            display: none;
        }

        .session-status.show {
            display: block;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group.mt-4 {
            margin-top: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 15px;
        }

        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(209, 213, 219, 0.5);
            border-radius: 12px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #a855f7;
            box-shadow: 
                0 0 0 3px rgba(168, 85, 247, 0.1),
                0 4px 12px rgba(168, 85, 247, 0.15);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        .input-error {
            margin-top: 8px;
            color: #dc2626;
            font-size: 14px;
            display: none;
        }

        .input-error.show {
            display: block;
        }

        .remember-container {
            display: flex;
            align-items: center;
            margin-top: 16px;
            margin-bottom: 20px;
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #a855f7;
        }

        .remember-label {
            font-size: 14px;
            color: #6b7280;
            cursor: pointer;
            user-select: none;
        }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .forgot-link {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .forgot-link:hover {
            color: #374151;
            background: rgba(107, 114, 128, 0.1);
        }

        .forgot-link:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(168, 85, 247, 0.5);
        }

        .login-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(118, 75, 162, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
        }

        .login-button:hover::before {
            left: 100%;
        }

        .login-button:active {
            transform: translateY(0);
        }

        .login-button:focus {
            outline: none;
            box-shadow: 
                0 6px 20px rgba(118, 75, 162, 0.4),
                0 0 0 3px rgba(168, 85, 247, 0.5);
        }

        /* Register Section Styling */
        .register-section {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid rgba(209, 213, 219, 0.3);
            text-align: center;
        }

        .register-text {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .register-button {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            color: #667eea;
            border: 2px solid rgba(102, 126, 234, 0.3);
            padding: 8px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .register-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.5s;
        }

        .register-button:hover {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
            border-color: rgba(102, 126, 234, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            color: #5b21b6;
        }

        .register-button:hover::before {
            left: 100%;
        }

        .register-button:active {
            transform: translateY(0);
        }

        .register-button:focus {
            outline: none;
            box-shadow: 
                0 4px 15px rgba(102, 126, 234, 0.2),
                0 0 0 3px rgba(168, 85, 247, 0.3);
        }

        /* Dark mode styles */
        @media (prefers-color-scheme: dark) {
            .login-container {
                background: rgba(31, 41, 55, 0.95);
                border: 1px solid rgba(75, 85, 99, 0.3);
            }

            .left-section {
                background: linear-gradient(
                    135deg,
                    rgba(168, 85, 247, 0.15) 0%,
                    rgba(59, 130, 246, 0.15) 50%,
                    rgba(236, 72, 153, 0.15) 100%
                );
            }

            .welcome-subtitle {
                color: #d1d5db;
            }

            .form-label {
                color: #f3f4f6;
            }

            .form-input {
                background: rgba(55, 65, 81, 0.8);
                border-color: rgba(75, 85, 99, 0.5);
                color: #f3f4f6;
            }

            .form-input::placeholder {
                color: #9ca3af;
            }

            .remember-label {
                color: #d1d5db;
            }

            .forgot-link {
                color: #d1d5db;
            }

            .forgot-link:hover {
                color: #f3f4f6;
                background: rgba(75, 85, 99, 0.3);
            }

            .register-section {
                border-top-color: rgba(75, 85, 99, 0.3);
            }

            .register-text {
                color: #d1d5db;
            }

            .register-button {
                background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
                color: #a78bfa;
                border-color: rgba(167, 139, 250, 0.3);
            }

            .register-button:hover {
                background: linear-gradient(135deg, rgba(168, 85, 247, 0.2) 0%, rgba(59, 130, 246, 0.2) 100%);
                border-color: rgba(167, 139, 250, 0.5);
                color: #c4b5fd;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 450px;
                min-height: auto;
            }

            .left-section {
                padding: 40px 30px 20px;
            }

            .right-section {
                padding: 20px 30px 40px;
            }

            .welcome-text {
                font-size: 28px;
            }

            .welcome-illustration {
                width: 120px;
                height: 120px;
                margin-bottom: 20px;
            }

            .welcome-illustration::after {
                font-size: 50px;
            }

            .welcome-subtitle {
                font-size: 16px;
                margin-bottom: 20px;
            }

            .decorative-circle {
                width: 80px;
                height: 80px;
            }

            .decorative-circle:nth-child(2) {
                width: 60px;
                height: 60px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                margin: 10px;
            }

            .left-section {
                padding: 30px 20px 15px;
            }

            .right-section {
                padding: 15px 20px 30px;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .login-button {
                width: 100%;
                margin-top: 8px;
            }

            .register-button {
                width: 100%;
                margin-top: 8px;
            }
        }

        /* Animation for form appearance */
        .login-container {
            animation: fadeInUp 0.6s ease-out;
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

        /* Subtle animation for register section */
        .register-section {
            animation: fadeIn 0.8s ease-out 0.3s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-section">
            <div class="decorative-circle"></div>
            <div class="decorative-circle"></div>
            <div class="left-content">
                <h1 class="welcome-text">Welcome Back</h1>
                <p class="welcome-subtitle">Sign in to continue to your account</p>
            </div>
        </div>
        
        <div class="right-section">
            <!-- Session Status -->
            <div class="session-status" id="sessionStatus">
                <!-- Laravel session status will be displayed here -->
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">{{ __('Email') }}</label>
                    <input 
                        id="email" 
                        class="form-input" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="username"
                        placeholder="Enter your email address"
                    />
                    <div class="input-error" id="emailError">
                        <!-- Laravel email errors will be displayed here -->
                    </div>
                </div>
                
                <!-- Password -->
                <div class="form-group mt-4">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input 
                        id="password" 
                        class="form-input"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password"
                        placeholder="Enter your password"
                    />
                    <div class="input-error" id="passwordError">
                        <!-- Laravel password errors will be displayed here -->
                    </div>
                </div>
                
                <!-- Remember Me -->
                <div class="remember-container">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        class="remember-checkbox"
                        name="remember"
                    >
                    <label for="remember_me" class="remember-label">
                        {{ __('Remember me') }}
                    </label>
                </div>
                
                <div class="form-footer">
                    @if (Route::has('password.request'))
                        <a 
                            class="forgot-link" 
                            href="{{ route('password.request') }}"
                        >
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                    
                    <button type="submit" class="login-button">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>

            <!-- Register Section -->
            <div class="register-section">
                <p class="register-text">Don't have an account?</p>
                @if (Route::has('register'))
                    <a 
                        class="register-button" 
                        href="{{ route('register') }}"
                    >
                        {{ __('Create Account') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-input');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.closest('.form-group').style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.closest('.form-group').style.transform = 'translateY(0)';
                });
            });
            
            // Add loading state to login button
            const loginButton = document.querySelector('.login-button');
            const form = document.querySelector('form');
            
            form.addEventListener('submit', function() {
                loginButton.style.opacity = '0.8';
                loginButton.innerHTML = 'Logging in...';
            });

            // Add subtle hover effects to register section
            const registerSection = document.querySelector('.register-section');
            const registerButton = document.querySelector('.register-button');
            
            if (registerButton) {
                registerButton.addEventListener('mouseenter', function() {
                    registerSection.style.transform = 'translateY(-1px)';
                });
                
                registerButton.addEventListener('mouseleave', function() {
                    registerSection.style.transform = 'translateY(0)';
                });
            }
        });
    </script>
</body>
</html>