<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Form - DepEd System</title>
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
                <h1 class="content-title">Self-Evaluation Form</h1>
                <p class="content-subtitle">Target Position: <strong style="color: #667eea;">{{ $targetPosition }}</strong></p>
            </div>
            
            @if($questions->isEmpty())
                <div class="card">
                    <div style="text-align: center; padding: 60px 20px;">
                        <i class="fa-solid fa-clipboard-question" style="font-size: 64px; color: #cbd5e0;"></i>
                        <h3 style="color: #2d3748; margin: 20px 0 10px;">No Questions Available</h3>
                        <p style="color: #718096; margin-bottom: 30px;">
                            There are no evaluation questions configured for the position "{{ $targetPosition }}" yet.
                        </p>
                        <a href="{{ route('evaluation.start') }}" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            ← Back to Position Selection
                        </a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('evaluation.save') }}">
                    @csrf
                    <input type="hidden" name="target_position" value="{{ $targetPosition }}">
                    
                    @foreach($questions as $category => $categoryQuestions)
                        <div class="card" style="margin-bottom: 30px;">
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 20px; margin: -24px -24px 20px -24px; border-radius: 8px 8px 0 0;">
                                <h3 style="margin: 0; font-size: 18px;">
                                    {{ $category }}@if(isset($categoryDescriptions[$category]) && $categoryDescriptions[$category]) <span style="font-weight: 400; font-size: 15px;">({{ $categoryDescriptions[$category] }})</span>@endif
                                </h3>
                            </div>
                            
                            @foreach($categoryQuestions as $index => $question)
                                <div style="margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #e2e8f0;">
                                    <label style="display: flex; align-items: flex-start; gap: 15px; cursor: pointer;">
                                        <input type="checkbox" name="question_{{ $question->id }}" value="1" style="width: 20px; height: 20px; cursor: pointer; accent-color: #667eea; flex-shrink: 0; margin-top: 2px;">
                                        <span style="flex: 1; font-weight: 500; color: #2d3748; font-size: 15px; line-height: 1.6;">
                                            {{ $question->title }}
                                            @if($question->required == 'YES')
                                                <span style="display: inline-block; margin-left: 8px; padding: 2px 8px; background-color: #fed7d7; color: #742a2a; border-radius: 4px; font-size: 11px; font-weight: 700;">REQUIRED</span>
                                            @endif
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                    
                    <div class="card" style="background: #f7fafc;">
                        <div style="display: flex; gap: 15px; justify-content: flex-end;">
                            <a href="{{ route('evaluation.start') }}" style="flex: 0 0 auto; display: flex; align-items: center; justify-content: center; background-color: #e2e8f0; color: #2d3748; padding: 14px 24px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 600; transition: all 0.3s;">
                                Cancel
                            </a>
                            <button type="submit" style="flex: 0 0 auto; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 32px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);">
                                Submit Evaluation
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </main>
    </div>

    <style>
        input[type="checkbox"]:checked {
            background-color: #667eea;
        }
        
        input[type="checkbox"] {
            border: 2px solid #cbd5e0;
            border-radius: 4px;
        }
    </style>
</body>
</html>
