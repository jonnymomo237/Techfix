<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - TechFix Cameroon</title>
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
        .page-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .page-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 520px;
            width: 100%;
        }
        .page-header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 35px 30px;
            text-align: center;
            color: white;
        }
        .page-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .page-header p {
            margin: 10px 0 0;
            opacity: 0.85;
        }
        .page-body {
            padding: 35px 30px;
        }
        .form-group {
            margin-bottom: 22px;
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
        .btn-primary {
            background: linear-gradient(135deg, #06BBCC, #0891b2);
            border: 1px solid transparent;
            color: #fff;
            font-weight: 700;
            padding: 14px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 14px 28px rgba(6, 187, 204, 0.18);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(6, 187, 204, 0.22);
        }
        .info-box {
            border-radius: 16px;
            background: #f8f9ff;
            padding: 18px;
            color: #4b5563;
            font-size: 0.95rem;
            border: 1px solid #e5e7eb;
        }
        .back-link {
            display: block;
            margin-top: 24px;
            text-align: center;
            color: #06BBCC;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .alert-danger, .alert-success {
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .page-body {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="page-card">
            <div class="page-header">
                <i class="fas fa-key fa-3x mb-3" style="color: #06BBCC;"></i>
                <h2>Reset Password</h2>
                <p>Enter the verification code from your email and choose a new password.</p>
            </div>
            <div class="page-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="fas fa-exclamation-circle"></i> Please fix the following</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Verification Code <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="text" name="code" class="form-control" placeholder="123456" value="{{ old('code') }}" required autocomplete="one-time-code">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="info-box">
                        Your password will be updated immediately after verification. Keep your code secure and use a strong new password.
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-circle me-2"></i> Reset Password
                    </button>
                </form>

                <a href="{{ route('login') }}" class="back-link"><i class="fas fa-arrow-left me-2"></i> Back to Login</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
