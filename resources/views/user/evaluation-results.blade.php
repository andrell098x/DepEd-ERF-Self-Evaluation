<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Results - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/user/evaluation.css') }}">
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
                    <a href="{{ route('profile') }}" class="nav-link">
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
                <h1 class="content-title">Evaluation Results</h1>
                <p class="content-subtitle">Target Position: <strong style="color: #667eea;">{{ $evaluation->target_position }}</strong></p>
            </div>
            
            <!-- Category Results -->
            @foreach($evaluation->category_results as $category => $result)
                <div class="card" style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                        <h3 style="margin: 0; font-size: 18px; color: #2d3748;">{{ $category }}</h3>
                        @if($result['passed'])
                            <span style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background-color: #c6f6d5; color: #22543d; border-radius: 20px; font-size: 14px; font-weight: 600;">
                                <i class="fa-solid fa-circle-check"></i> Requirements Fulfilled
                            </span>
                        @else
                            <span style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; background-color: #fed7d7; color: #742a2a; border-radius: 20px; font-size: 14px; font-weight: 600;">
                                <i class="fa-solid fa-circle-xmark"></i> Requirements Not Met
                            </span>
                        @endif
                    </div>
                    <div style="color: #718096;">
                        <p style="margin: 0 0 8px 0;">
                            <strong>Required:</strong> {{ $result['required_checked'] }} out of {{ $result['required_count'] }} met
                        </p>
                        <p style="margin: 0;">
                            <strong>Optional:</strong> {{ $result['optional_checked'] }} out of {{ $result['optional_count'] }} met (at least 1 required)
                        </p>
                    </div>
                </div>
            @endforeach
            
            <!-- Overall Result -->
            <div class="card" style="background: linear-gradient(135deg, {{ $evaluation->overall_passed ? '#48bb78' : '#f56565' }} 0%, {{ $evaluation->overall_passed ? '#38a169' : '#e53e3e' }} 100%); color: white; text-align: center; padding: 40px;">
                <div style="font-size: 64px; margin-bottom: 20px;">
                    @if($evaluation->overall_passed)
                        <i class="fa-solid fa-circle-check"></i>
                    @else
                        <i class="fa-solid fa-circle-xmark"></i>
                    @endif
                </div>
                <h2 style="margin: 0 0 10px 0; font-size: 32px;">
                    @if($evaluation->overall_passed)
                        Congratulations!
                    @else
                        Requirements Not Met
                    @endif
                </h2>
                <p style="font-size: 18px; margin: 0; opacity: 0.9;">
                    @if($evaluation->overall_passed)
                        You have met all the requirements for the position of {{ $evaluation->target_position }}.
                    @else
                        You have not met all the requirements for the position of {{ $evaluation->target_position }}. Please review the requirements and try again.
                    @endif
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="card" style="background: #f7fafc;">
                <div style="display: flex; gap: 15px; justify-content: center;">
                    <a href="{{ route('dashboard') }}" style="flex: 0 0 auto; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);">
                        <i class="fa-solid fa-home" style="margin-right: 8px;"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
