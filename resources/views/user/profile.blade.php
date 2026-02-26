<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/user/profile.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <div style="text-align: center; margin-bottom: 15px;">
                    <img src="{{ asset('images/depedlogo.png') }}" alt="DepEd Logo" style="height: 60px; width: auto;">
                </div>
                <h2>DepEd System</h2>
                <p>ERF Self-Evaluation</p>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('profile') }}" class="nav-link active">
                        <span class="nav-icon"><i class="fa-solid fa-user"></i></span>
                        Profile
                    </a>
                </div>
            </div>
            
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1 class="content-title">Profile</h1>
                <p class="content-subtitle">Manage your account information</p>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="card">
                <h3 class="card-title">Personal Information</h3>
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Employee Number</label>
                            <input type="text" name="employee_number" value="{{ old('employee_number', Auth::user()->employee_number) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" readonly>
                            <small style="color: #718096;">Employee number cannot be changed</small>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', Auth::user()->first_name) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Middle Name</label>
                            <input type="text" name="middle_name" value="{{ old('middle_name', Auth::user()->middle_name) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', Auth::user()->last_name) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">School/Division</label>
                            <select name="school_division" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                                <option value="">Select School/Division</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->name }}" {{ old('school_division', Auth::user()->school_division) == $school->name ? 'selected' : '' }}>
                                        {{ $school->name }} @if($school->abbreviation)({{ $school->abbreviation }})@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Contact Number</label>
                            <input type="text" name="contact" value="{{ old('contact', Auth::user()->contact) }}" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500;">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <div class="card">
                <h3 class="card-title">Change Password</h3>
                
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Current Password</label>
                        <input type="password" name="current_password" 
                               style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">New Password</label>
                            <input type="password" name="password" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #2d3748;">Confirm New Password</label>
                            <input type="password" name="password_confirmation" 
                                   style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 14px;" required>
                        </div>
                    </div>
                    
                    <div style="margin-top: 30px;">
                        <button type="submit" style="background-color: #38a169; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500;">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>

            <div class="card">
                <h3 class="card-title">Account Information</h3>
                <div style="background-color: #f7fafc; padding: 20px; border-radius: 6px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <strong style="color: #2d3748;">Member Since:</strong><br>
                            <span style="color: #718096;">{{ Auth::user()->created_at->format('F j, Y') }}</span>
                        </div>
                        <div>
                            <strong style="color: #2d3748;">Last Updated:</strong><br>
                            <span style="color: #718096;">{{ Auth::user()->updated_at->format('F j, Y g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
