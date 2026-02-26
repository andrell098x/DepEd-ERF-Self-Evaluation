<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/user/dashboard.css') }}">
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
                    <a href="{{ route('dashboard') }}" class="nav-link active">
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
                <h1 class="content-title">Dashboard</h1>
                <p class="content-subtitle">Welcome to your DepEd ERF Self-Evaluation dashboard</p>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="card">
                <h3 class="card-title">Welcome Back!</h3>
                <p>Hello <strong>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong>, welcome to the DepEd ERF Self-Evaluation System.</p>
                
                <div style="margin-top: 30px;">
                    <a href="{{ route('evaluation.start') }}" class="btn-evaluation">
                        <i class="fa-solid fa-clipboard-check"></i> Start Self-Evaluation
                    </a>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">Quick Stats</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: #f7fafc; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 24px; font-weight: bold; color: #2d3748;">{{ $totalEvaluations }}</div>
                        <div style="color: #718096; font-size: 14px;">Total Evaluations</div>
                    </div>
                    <div style="background: #f7fafc; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 24px; font-weight: bold; color: #22543d;">{{ $passedEvaluations }}</div>
                        <div style="color: #718096; font-size: 14px;">Passed</div>
                    </div>
                    <div style="background: #f7fafc; padding: 20px; border-radius: 6px; text-align: center;">
                        <div style="font-size: 24px; font-weight: bold; color: #742a2a;">{{ $failedEvaluations }}</div>
                        <div style="color: #718096; font-size: 14px;">Failed</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">Recent Activity</h3>
                @if($evaluations->count() > 0)
                    <div style="overflow-x: auto; max-height: 350px; overflow-y: auto;">
                        <table>
                            <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                                <tr>
                                    <th>Target Position</th>
                                    <th>Result</th>
                                    <th>Date Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evaluations as $evaluation)
                                <tr>
                                    <td>{{ $evaluation->target_position }}</td>
                                    <td>
                                        @if($evaluation->overall_passed)
                                            <span style="display: inline-block; padding: 4px 12px; background-color: #c6f6d5; color: #22543d; border-radius: 12px; font-size: 12px; font-weight: 600;">PASSED</span>
                                        @else
                                            <span style="display: inline-block; padding: 4px 12px; background-color: #fed7d7; color: #742a2a; border-radius: 12px; font-size: 12px; font-weight: 600;">FAILED</span>
                                        @endif
                                    </td>
                                    <td>{{ $evaluation->created_at->format('M d, Y h:i A') }}</td>
                                    <td>
                                        <a href="{{ route('evaluation.results', $evaluation->id) }}" style="display: inline-block; padding: 6px 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 4px; font-size: 13px;">View Results</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="color: #718096;">No recent activity to display.</p>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
