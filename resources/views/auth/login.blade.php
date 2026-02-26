<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DepEd Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
    <style>
        .alert {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 14px;
            text-align: center;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert strong {
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ asset('images/depedlogo.png') }}" alt="DepEd Logo" style="height: 80px; width: auto;">
        </div>
        <h1 class="title">Department of Education</h1>
        <p class="subtitle">Login to your account</p>

        @if (session('success'))
            <div class="alert alert-success">
                <strong>Success!</strong><br>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('login'))
            <div class="alert alert-danger">
                <strong>Login Failed!</strong><br>
                {{ $errors->first('login') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-group">
                <label>Employee Number</label>
                <input type="text" name="eNumber" value="{{ old('eNumber') }}" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

        <!-- Register link -->
        <p class="register-link">
            Don’t have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>
    </div>
</div>

</body>
</html>
