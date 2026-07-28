<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TechFix Cameroon</title>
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
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }
        .register-header {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .register-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .register-header p {
            margin: 10px 0 0;
            opacity: 0.8;
        }
        .register-body {
            padding: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            color: #333;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-right: none;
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
        .role-card {
            cursor: pointer;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: all 0.3s;
            text-align: center;
            height: 100%;
        }
        .role-card:hover {
            border-color: #06BBCC;
            background: #f0f9ff;
        }
        .role-card.selected {
            border-color: #06BBCC;
            background: linear-gradient(135deg, rgba(6,187,204,0.1), rgba(8,145,178,0.1));
        }
        .role-card i {
            font-size: 40px;
            margin-bottom: 10px;
            color: #06BBCC;
        }
        .role-card h5 {
            margin: 10px 0 5px;
            font-size: 16px;
            font-weight: 600;
        }
        .role-card p {
            font-size: 12px;
            color: #666;
            margin: 0;
        }
        .role-card input {
            display: none;
        }
        .btn-register {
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
        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(6, 187, 204, 0.22);
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .login-link a {
            color: #06BBCC;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        .alert-danger {
            border-radius: 10px;
            font-size: 14px;
        }
        @media (max-width: 576px) {
            .register-body {
                padding: 20px;
            }
            .role-card {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-wrench fa-3x mb-2" style="color: #06BBCC;"></i>
                <h2>Join TechFix</h2>
                <p>Create your account to get started</p>
            </div>
            <div class="register-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="fas fa-exclamation-circle"></i> Please fix the following:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Full Name -->
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <!-- First & Last Name Row -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">First Name (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="first_name" class="form-control" placeholder="First name" value="{{ old('first_name') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Last Name (Optional)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="last_name" class="form-control" placeholder="Last name" value="{{ old('last_name') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label class="form-label">Phone Number (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="tel" name="phone" class="form-control" placeholder="+237 6XX XXX XXX" value="{{ old('phone') }}">
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="form-group">
                        <label class="form-label">I want to <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="role-card" data-role="client">
                                    <i class="fas fa-user-tie"></i>
                                    <h5>📋 Book Services</h5>
                                    <p>Find & hire trusted technicians</p>
                                    <input type="radio" name="role" value="client" {{ old('role', request('role', 'client')) == 'client' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="role-card" data-role="technician">
                                    <i class="fas fa-tools"></i>
                                    <h5>🔧 Offer Services</h5>
                                    <p>Grow your business with us</p>
                                    <input type="radio" name="role" value="technician" {{ old('role', request('role')) == 'technician' ? 'checked' : '' }}>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input id="password" type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password" aria-label="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Re-enter your password" required>
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#password_confirmation" aria-label="Show password"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus me-2"></i> Create Account
                    </button>

                    <div class="login-link">
                        <p class="mb-0">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Role selection styling
        document.querySelectorAll('.role-card').forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                document.querySelectorAll('.role-card').forEach(c => {
                    c.classList.remove('selected');
                });
                this.classList.add('selected');
            });
            
            if (card.querySelector('input[type="radio"]').checked) {
                card.classList.add('selected');
            }
        });
    </script>
</body>
</html>