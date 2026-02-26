<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluation Categories - DepEd System</title>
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
                        <a href="{{ route('admin.evaluation-records') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-file-lines"></i></span>
                            Evaluation Records
                        </a>
                        <a href="{{ route('admin.questionnaires') }}" class="dropdown-item">
                            <span class="nav-icon"><i class="fa-solid fa-circle-question"></i></span>
                            Questionnaire
                        </a>
                        <a href="{{ route('admin.evaluation-categories') }}" class="dropdown-item active">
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
                <h1 class="content-title">Evaluation Categories Management</h1>
                <p class="content-subtitle">Manage evaluation categories and criteria</p>
            </div>
            
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Categories List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Evaluation Categories</h3>
                    <button class="btn-add" onclick="openAddModal()">+ Add Category</button>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Date Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->description ?? '-' }}</td>
                                <td>{{ $category->created_at->format('M d, Y') }}</td>
                                <td>
                                    <button class="action-btn btn-edit" data-id="{{ $category->id }}" data-name="{{ $category->name }}" data-description="{{ $category->description }}" onclick="openEditModal(this.dataset.id, this.dataset.name, this.dataset.description)">Edit</button>
                                    <form method="POST" action="{{ route('admin.evaluation-categories.delete', $category->id) }}" style="display: inline; margin-left: 5px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn btn-delete" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: #718096;">
                                    No evaluation categories created yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Category Modal -->
    <div id="addModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Category</h2>
                <span class="close-btn" onclick="closeAddModal()">&times;</span>
            </div>
            <form method="POST" action="{{ route('admin.evaluation-categories.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="name" placeholder="Enter category name" required>
                    </div>
                    <div class="form-group">
                        <label>Description (Optional)</label>
                        <input type="text" name="description" placeholder="Enter description">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeAddModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Add Category</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Category</h2>
                <span class="close-btn" onclick="closeEditModal()">&times;</span>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" id="edit_name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" id="edit_description" name="description">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Update Category</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        function openEditModal(id, name, description) {
            const modal = document.getElementById('editModal');
            modal.style.display = 'block';
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description || '';
            document.getElementById('editForm').action = '/admin/evaluation-categories/' + id + '/update';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            if (event.target == addModal) {
                closeAddModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>