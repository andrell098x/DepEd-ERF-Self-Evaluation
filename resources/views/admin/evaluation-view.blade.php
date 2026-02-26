<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Details - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/admin/positions.css') }}">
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
                <h2>Admin Panel</h2>
                <p>ERF Management System</p>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
                        Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.users') }}" class="nav-link">
                        <span class="nav-icon"><i class="fa-solid fa-users"></i></span>
                        Users
                    </a>
                </div>
                <div class="nav-item nav-dropdown">
                    <a href="#" class="nav-link" onclick="toggleDropdown(event)">
                        <span class="nav-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        Evaluation Management
                        <span class="dropdown-arrow">▼</span>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('admin.evaluation-records') }}" class="dropdown-item active">
                            <span class="nav-icon"><i class="fa-solid fa-file-lines"></i></span>
                            Evaluation Records
                        </a>
                        <a href="{{ route('admin.questionnaires') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-circle-question"></i></span>
                            Questionnaire
                        </a>
                        <a href="{{ route('admin.evaluation-categories') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-folder"></i></span>
                            Category
                        </a>
                    </div>
                </div>
                <div class="nav-item nav-dropdown">
                    <a href="#" class="nav-link" onclick="toggleDropdown(event)">
                        <span class="nav-icon"><i class="fa-solid fa-gear"></i></span>
                        Settings
                        <span class="dropdown-arrow">▼</span>
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('admin.schools') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-school"></i></span>
                            School/Division
                        </a>
                        <a href="{{ route('admin.position-categories') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-list"></i></span>
                            Position Categories
                        </a>
                        <a href="{{ route('admin.positions') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-briefcase"></i></span>
                            Positions
                        </a>
                    </div>
                </div>
            </div>
            
            <script>
                function toggleDropdown(event) {
                    event.preventDefault();
                    const dropdown = event.currentTarget.parentElement;
                    dropdown.classList.toggle('active');
                }
            </script>
            
            <div class="user-info">
                <div class="user-name">Administrator</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1 class="content-title">Evaluation Details</h1>
                <p class="content-subtitle">Submitted by: <strong>{{ $evaluation->user->first_name }} {{ $evaluation->user->last_name }}</strong></p>
            </div>
            
            <!-- User Information -->
            <div class="card" style="margin-bottom: 20px;">
                <h3 style="margin: 0 0 15px 0; font-size: 18px; color: #2d3748;">Applicant Information</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; color: #4a5568;">
                    <div>
                        <strong>Employee Number:</strong> {{ $evaluation->user->employee_number }}
                    </div>
                    <div>
                        <strong>Email:</strong> {{ $evaluation->user->email }}
                    </div>
                    <div>
                        <strong>School/Division:</strong> {{ $evaluation->user->school_division }}
                    </div>
                    <div>
                        <strong>Contact:</strong> {{ $evaluation->user->contact }}
                    </div>
                    <div>
                        <strong>Target Position:</strong> {{ $evaluation->target_position }}
                    </div>
                    <div>
                        <strong>Date Submitted:</strong> {{ $evaluation->created_at->format('M d, Y h:i A') }}
                    </div>
                </div>
            </div>
            
            <!-- Evaluation Form with Answers -->
            <div class="card" style="margin-bottom: 20px;">
                <h3 style="margin: 0 0 20px 0; font-size: 18px; color: #2d3748;">Evaluation Form & Responses</h3>
                
                @php
                    $categoryOrder = ['Education', 'Experience', 'Training', 'Eligibility'];
                    $allQuestions = \App\Models\Questionnaire::where('position', $evaluation->target_position)
                        ->orderBy('title')
                        ->get()
                        ->groupBy('category');
                    
                    $questions = collect();
                    foreach ($categoryOrder as $cat) {
                        if ($allQuestions->has($cat)) {
                            $questions->put($cat, $allQuestions->get($cat));
                        }
                    }
                    foreach ($allQuestions as $cat => $catQuestions) {
                        if (!in_array($cat, $categoryOrder)) {
                            $questions->put($cat, $catQuestions);
                        }
                    }
                @endphp
                
                @foreach($questions as $category => $categoryQuestions)
                    <div style="margin-bottom: 30px;">
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 20px; margin: 0 -24px 15px -24px; border-radius: 8px;">
                            <h4 style="margin: 0; font-size: 16px;">{{ $category }}</h4>
                        </div>
                        
                        @foreach($categoryQuestions as $question)
                            @php
                                $isChecked = isset($evaluation->responses['question_' . $question->id]) && $evaluation->responses['question_' . $question->id];
                            @endphp
                            <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: flex-start; gap: 15px;">
                                <div style="flex-shrink: 0; margin-top: 2px;">
                                    @if($isChecked)
                                        <i class="fa-solid fa-square-check" style="font-size: 20px; color: #667eea;"></i>
                                    @else
                                        <i class="fa-regular fa-square" style="font-size: 20px; color: #cbd5e0;"></i>
                                    @endif
                                </div>
                                <div style="flex: 1;">
                                    <span style="font-weight: 500; color: #2d3748; font-size: 15px; line-height: 1.6;">
                                        {{ $question->title }}
                                    </span>
                                    @if($question->required === 'YES')
                                        <span style="display: inline-block; margin-left: 8px; padding: 2px 8px; background-color: #fed7d7; color: #742a2a; border-radius: 8px; font-size: 11px; font-weight: 600;">REQUIRED</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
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
                        PASSED
                    @else
                        FAILED
                    @endif
                </h2>
                <p style="font-size: 18px; margin: 0; opacity: 0.9;">
                    @if($evaluation->overall_passed)
                        The applicant has met all the requirements for the position of {{ $evaluation->target_position }}.
                    @else
                        The applicant has not met all the requirements for the position of {{ $evaluation->target_position }}.
                    @endif
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="card" style="background: #f7fafc;">
                <div style="display: flex; gap: 15px; justify-content: center;">
                    <a href="{{ route('admin.evaluation-records') }}" style="flex: 0 0 auto; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px 32px; border-radius: 8px; text-decoration: none; font-size: 16px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 6px rgba(102, 126, 234, 0.3);">
                        <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to Records
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
