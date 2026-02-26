<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Positions - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/admin/positions.css') }}?v={{ time() }}">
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
                        <a href="{{ route('admin.positions') }}" class="dropdown-item active">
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
                <h1 class="content-title">Position Management</h1>
                <p class="content-subtitle">Manage positions and job titles</p>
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
            
            <!-- Filter and Search -->
            <div class="filter-section">
                <div class="filter-dropdown">
                    <label>Category:</label>
                    <select id="categoryFilter" onchange="applyFilters()">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}" {{ request('category') == $category->name ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search positions..." onkeyup="applyFilters()" value="{{ request('search') }}">
                </div>
            </div>
            
            <!-- Positions List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Positions</h3>
                    <button class="btn-add" onclick="openAddPositionModal()">+ Add Position</button>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>Position Title</th>
                                <th>Category</th>
                                <th>Date Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="positionsTableBody">
                            @forelse($positions as $position)
                            <tr data-category="{{ $position->category }}">
                                <td>{{ $position->title }}</td>
                                <td>{{ $position->category }}</td>
                                <td>{{ $position->created_at->format('M d, Y') }}</td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editPosition(@json($position))'>Edit</button>
                                    <button class="action-btn btn-delete" onclick="deletePosition({{ $position->id }})">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr id="noDataRow">
                                <td colspan="4" style="text-align: center; padding: 40px; color: #718096;">
                                    No positions added yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Position Modal -->
    <div id="addPositionModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-height: fit-content !important; height: auto !important;">
            <div class="modal-header">
                <h2>Add New Position</h2>
                <span class="close-btn" onclick="closeAddPositionModal()">&times;</span>
            </div>
            <form method="POST" action="{{ route('admin.positions.store') }}" style="margin: 0; padding: 0;">
                @csrf
                
                <!-- Hidden fields to preserve filters -->
                <input type="hidden" name="filter_category" value="{{ request('category') }}">
                <input type="hidden" name="filter_search" value="{{ request('search') }}">
                
                <div class="modal-body" style="padding: 16px;">
                    <div class="form-group">
                        <label>Position Title <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="Enter position title">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Category <span style="color: #e53e3e;">*</span></label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}" {{ old('category') == $category->name ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="margin: 0; padding: 12px 16px;">
                    <button type="button" class="btn-cancel" onclick="closeAddPositionModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Add Position</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Position Modal -->
    <div id="editPositionModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-height: fit-content !important; height: auto !important;">
            <div class="modal-header">
                <h2>Edit Position</h2>
                <span class="close-btn" onclick="closeEditPositionModal()">&times;</span>
            </div>
            <form method="POST" id="editPositionForm" style="margin: 0; padding: 0;">
                @csrf
                
                <!-- Hidden fields to preserve filters -->
                <input type="hidden" name="filter_category" id="edit_filter_category" value="{{ request('category') }}">
                <input type="hidden" name="filter_search" id="edit_filter_search" value="{{ request('search') }}">
                
                <div class="modal-body" style="padding: 16px;">
                    <div class="form-group">
                        <label>Position Title <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="title" id="edit_position_title" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Category <span style="color: #e53e3e;">*</span></label>
                        <select name="category" id="edit_position_category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="margin: 0; padding: 12px 16px;">
                    <button type="button" class="btn-cancel" onclick="closeEditPositionModal()">Cancel</button>
                    <button type="submit" class="btn-submit">Update Position</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddPositionModal() {
            document.getElementById('addPositionModal').style.display = 'flex';
        }

        function closeAddPositionModal() {
            document.getElementById('addPositionModal').style.display = 'none';
        }

        function editPosition(position) {
            document.getElementById('edit_position_title').value = position.title;
            document.getElementById('edit_position_category').value = position.category;
            
            // Preserve current filter values
            const urlParams = new URLSearchParams(window.location.search);
            document.getElementById('edit_filter_category').value = urlParams.get('category') || '';
            document.getElementById('edit_filter_search').value = urlParams.get('search') || '';
            
            document.getElementById('editPositionForm').action = '/admin/positions/' + position.id + '/update';
            document.getElementById('editPositionModal').style.display = 'flex';
        }

        function closeEditPositionModal() {
            document.getElementById('editPositionModal').style.display = 'none';
        }

        function deletePosition(id) {
            if (!confirm('Are you sure you want to delete this position?')) {
                return;
            }
            
            // Create form with current filter parameters
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/positions/' + id;
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrfToken);
            
            // Add DELETE method
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            // Add filter parameters
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('category')) {
                const categoryField = document.createElement('input');
                categoryField.type = 'hidden';
                categoryField.name = 'filter_category';
                categoryField.value = urlParams.get('category');
                form.appendChild(categoryField);
            }
            if (urlParams.get('search')) {
                const searchField = document.createElement('input');
                searchField.type = 'hidden';
                searchField.name = 'filter_search';
                searchField.value = urlParams.get('search');
                form.appendChild(searchField);
            }
            
            document.body.appendChild(form);
            form.submit();
        }

        // Filter and search functionality
        function applyFilters() {
            const categoryFilter = document.getElementById('categoryFilter').value.toLowerCase();
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#positionsTableBody tr:not(#noDataRow)');
            let visibleCount = 0;

            rows.forEach(row => {
                const category = row.getAttribute('data-category').toLowerCase();
                const text = row.textContent.toLowerCase();
                
                const matchesCategory = categoryFilter === '' || category === categoryFilter;
                const matchesSearch = searchTerm === '' || text.includes(searchTerm);
                
                if (matchesCategory && matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no data message
            const noDataRow = document.getElementById('noDataRow');
            if (noDataRow) {
                noDataRow.style.display = visibleCount === 0 ? '' : 'none';
            }

            // Update URL with filter parameters
            const url = new URL(window.location);
            if (categoryFilter) {
                url.searchParams.set('category', document.getElementById('categoryFilter').value);
            } else {
                url.searchParams.delete('category');
            }
            if (searchTerm) {
                url.searchParams.set('search', document.getElementById('searchInput').value);
            } else {
                url.searchParams.delete('search');
            }
            window.history.replaceState({}, '', url);
        }

        // Apply filters on page load
        document.addEventListener('DOMContentLoaded', function() {
            applyFilters();
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addPositionModal');
            const editModal = document.getElementById('editPositionModal');
            if (event.target == addModal) {
                closeAddPositionModal();
            }
            if (event.target == editModal) {
                closeEditPositionModal();
            }
        }
    </script>
</body>
</html>
