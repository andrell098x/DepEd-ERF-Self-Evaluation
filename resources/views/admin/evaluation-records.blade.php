<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Records - DepEd System</title>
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
                    const clickedDropdown = event.currentTarget.parentElement;
                    const allDropdowns = document.querySelectorAll('.nav-dropdown');
                    
                    // Close all other dropdowns
                    allDropdowns.forEach(dropdown => {
                        if (dropdown !== clickedDropdown) {
                            dropdown.classList.remove('active');
                        }
                    });
                    
                    // Toggle the clicked dropdown
                    clickedDropdown.classList.toggle('active');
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
                <h1 class="content-title">Evaluation Records</h1>
                <p class="content-subtitle">View all submitted self-evaluations</p>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <!-- Evaluations List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Evaluations</h3>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>Employee Number</th>
                                <th>Name</th>
                                <th>Target Position</th>
                                <th>Result</th>
                                <th>Date Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $evaluation)
                            <tr>
                                <td>{{ $evaluation->user->employee_number }}</td>
                                <td>{{ $evaluation->user->first_name }} {{ $evaluation->user->last_name }}</td>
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
                                    <a href="{{ route('admin.evaluation-view', $evaluation->id) }}" class="action-btn btn-edit">View Details</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px; color: #718096;">
                                    No evaluations submitted yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
