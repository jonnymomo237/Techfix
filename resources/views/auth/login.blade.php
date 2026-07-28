<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TechFix Cameroon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }
        .login-header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 35px 30px;
            text-align: center;
            color: white;
        }
        .login-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .login-header p {
            margin: 10px 0 0;
            opacity: 0.8;
        }
        .login-body {
            padding: 35px 30px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            color: #333;
        }
        .input-group {
            border-radius: 10px;
            overflow: hidden;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-right: none;
            padding: 12px 15px;
        }
        .form-control {
            border: 1px solid #e0e0e0;
            border-left: none;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #06BBCC;
            box-shadow: none;
        }
        .form-control:focus + .input-group-text {
            border-color: #06BBCC;
        }
        .checkbox-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .checkbox-group label {
            margin: 0;
            font-size: 14px;
        }
        .forgot-link {
            font-size: 14px;
            color: #06BBCC;
            text-decoration: none;
        }
        .forgot-link:hover {
            text-decoration: underline;
        }
        .btn-login {
            background: linear-gradient(135deg, #06BBCC, #0891b2);
            border: 1px solid transparent;
            color: #fff;
            padding: 14px;
            font-weight: 700;
            font-size: 16px;
            border-radius: 1rem;
            width: 100%;
            margin-top: 10px;
            box-shadow: 0 14px 28px rgba(6, 187, 204, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(6, 187, 204, 0.22);
        }
        .register-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }
        .register-link p {
            margin: 0;
            font-size: 14px;
        }
        .register-link a {
            color: #06BBCC;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .alert-danger {
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .login-body {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <i class="fas fa-wrench fa-3x mb-2" style="color: #06BBCC;"></i>
                <h2>Welcome Back</h2>
                <p>Sign in to your TechFix account</p>
            </div>
            <div class="login-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="fas fa-exclamation-circle"></i> Login Failed</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input id="password" type="password" name="password" class="form-control" placeholder="Enter your password" required>
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password" aria-label="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="checkbox-group">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="forgot-link" href="{{ route('password.request') }}">
                                <i class="fas fa-key"></i> Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i> Sign In
                    </button>

                    <div class="register-link">
                        <p>Don't have an account? <a href="{{ route('register') }}">Create Account</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility for pages using FontAwesome
        document.addEventListener('click', function(e){
            var btn = e.target.closest('.toggle-password');
            if (!btn) return;
            var selector = btn.getAttribute('data-target');
            var input = selector ? document.querySelector(selector) : btn.parentNode.querySelector('input[type="password"], input[type="text"]');
            if (!input) return;
            if (input.type === 'password') { input.type = 'text';
                var icon = btn.querySelector('i'); if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }}
            else { input.type = 'password'; var icon = btn.querySelector('i'); if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }}
        });
    </script>
</body>
</html>