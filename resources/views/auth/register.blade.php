<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DepEd Registration</title>
    <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}">
    <style>
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-card">
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ asset('images/depedlogo.png') }}" alt="DepEd Logo" style="height: 80px; width: auto;">
        </div>
        <h1 class="title">Department of Education</h1>
        <p class="subtitle">Create an Account</p>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="form-group">
                <label>Employee Number</label>
                <input type="text" name="employee_number" value="{{ old('employee_number') }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required>
                </div>

                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Middle Name (Optional)</label>
                <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}">
            </div>

            <div class="form-group">
                <label>School / Division</label>
                <select name="school_division" required>
                    <option value="" disabled {{ old('school_division') ? '' : 'selected' }}>SELECT</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->name }}" {{ old('school_division') == $school->name ? 'selected' : '' }}>
                            {{ $school->abbreviation ? $school->abbreviation . ' - ' : '' }}{{ $school->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" value="{{ old('contact') }}" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>
            </div>

            <button type="submit" class="btn-register">
                Register
            </button>

            <p class="login-link">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </form>
    </div>
</div>

<script>
    // Function to capitalize first letter of each word
    function capitalizeWords(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value;
            let cursorPosition = e.target.selectionStart;
            
            // Capitalize first letter of each word (after space only, not dash)
            let capitalized = value.replace(/(?:^|\s)\w/g, function(match) {
                return match.toUpperCase();
            });
            
            e.target.value = capitalized;
            
            // Restore cursor position
            e.target.setSelectionRange(cursorPosition, cursorPosition);
        });
    }

    // Apply to name fields
    capitalizeWords(document.getElementById('first_name'));
    capitalizeWords(document.getElementById('last_name'));
    capitalizeWords(document.getElementById('middle_name'));
</script>

</body>
</html>
