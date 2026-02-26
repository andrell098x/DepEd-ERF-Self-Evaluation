<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Schools - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/admin/schools.css') }}">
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
                        <a href="{{ route('admin.schools') }}" class="dropdown-item active">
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
                <h1 class="content-title">School/Division Management</h1>
                <p class="content-subtitle">Manage schools and division offices</p>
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
                <div class="filter-buttons">
                    <button class="filter-btn active" onclick="filterSchools('all')">Show All</button>
                    <button class="filter-btn" onclick="filterSchools('School')">Schools Only</button>
                    <button class="filter-btn" onclick="filterSchools('Division')">Divisions Only</button>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search by name, abbreviation, or type..." onkeyup="searchSchools()">
                </div>
            </div>
            
            <!-- Schools List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Schools/Divisions</h3>
                    <button class="btn-add" onclick="openAddSchoolModal()">+ Add School/Division</button>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>School/Division Name</th>
                                <th>Abbreviation</th>
                                <th>Type</th>
                                <th>Date Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="schoolsTableBody">
                            @forelse($schools as $school)
                            <tr data-type="{{ $school->division }}">
                                <td>{{ $school->name }}</td>
                                <td>{{ $school->abbreviation ?? 'N/A' }}</td>
                                <td>{{ $school->division ?? 'N/A' }}</td>
                                <td>{{ $school->created_at->format('M d, Y') }}</td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editSchool(@json($school))'>Edit</button>
                                    <button class="action-btn btn-delete" onclick="deleteSchool({{ $school->id }})">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr id="noDataRow">
                                <td colspan="5" style="text-align: center; padding: 40px; color: #718096;">
                                    No schools/divisions added yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add School Modal -->
    <div id="addSchoolModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New School/Division</h2>
                <span class="close-btn" onclick="closeAddSchoolModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.schools.store') }}">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_type" value="{{ request('type') }}">
                    <input type="hidden" name="filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>School/Division Name <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="name" required value="{{ old('name') }}" placeholder="Enter school or division office name">
                    </div>

                    <div class="form-group">
                        <label>Abbreviation</label>
                        <input type="text" name="abbreviation" value="{{ old('abbreviation') }}" placeholder="e.g., GCCNHS, SDO">
                    </div>

                    <div class="form-group">
                        <label>Type <span style="color: #e53e3e;">*</span></label>
                        <select name="division" required>
                            <option value="">Select Type</option>
                            <option value="School" {{ old('division') == 'School' ? 'selected' : '' }}>School</option>
                            <option value="Division" {{ old('division') == 'Division' ? 'selected' : '' }}>Division</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeAddSchoolModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Add School/Division</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit School Modal -->
    <div id="editSchoolModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit School/Division</h2>
                <span class="close-btn" onclick="closeEditSchoolModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editSchoolForm">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_type" id="edit_filter_type" value="{{ request('type') }}">
                    <input type="hidden" name="filter_search" id="edit_filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>School/Division Name <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="name" id="edit_school_name" required>
                    </div>

                    <div class="form-group">
                        <label>Abbreviation</label>
                        <input type="text" name="abbreviation" id="edit_school_abbreviation" placeholder="e.g., GCCNHS, SDO">
                    </div>

                    <div class="form-group">
                        <label>Type <span style="color: #e53e3e;">*</span></label>
                        <select name="division" id="edit_school_division" required>
                            <option value="">Select Type</option>
                            <option value="School">School</option>
                            <option value="Division">Division</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeEditSchoolModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Update School/Division</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddSchoolModal() {
            document.getElementById('addSchoolModal').style.display = 'flex';
        }

        function closeAddSchoolModal() {
            document.getElementById('addSchoolModal').style.display = 'none';
        }

        function editSchool(school) {
            document.getElementById('edit_school_name').value = school.name;
            document.getElementById('edit_school_abbreviation').value = school.abbreviation || '';
            document.getElementById('edit_school_division').value = school.division || '';
            
            // Preserve current filter values
            const urlParams = new URLSearchParams(window.location.search);
            document.getElementById('edit_filter_type').value = urlParams.get('type') || '';
            document.getElementById('edit_filter_search').value = urlParams.get('search') || '';
            
            document.getElementById('editSchoolForm').action = '/admin/schools/' + school.id + '/update';
            document.getElementById('editSchoolModal').style.display = 'flex';
        }

        function closeEditSchoolModal() {
            document.getElementById('editSchoolModal').style.display = 'none';
        }

        function deleteSchool(id) {
            if (!confirm('Are you sure you want to delete this school/division?')) {
                return;
            }
            
            // Create form with current filter parameters
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/schools/' + id;
            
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
            
            // Add filter parameters - schools page uses button-based filters
            if (currentFilter && currentFilter !== 'all') {
                const typeField = document.createElement('input');
                typeField.type = 'hidden';
                typeField.name = 'filter_type';
                typeField.value = currentFilter;
                form.appendChild(typeField);
            }
            
            const searchTerm = document.getElementById('searchInput').value;
            if (searchTerm) {
                const searchField = document.createElement('input');
                searchField.type = 'hidden';
                searchField.name = 'filter_search';
                searchField.value = searchTerm;
                form.appendChild(searchField);
            }
            
            document.body.appendChild(form);
            form.submit();
        }

        // Filter functionality
        let currentFilter = 'all';

        function filterSchools(type) {
            currentFilter = type;
            
            // Update active button
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            applyFilters();
        }

        function searchSchools() {
            applyFilters();
        }

        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#schoolsTableBody tr:not(#noDataRow)');
            let visibleCount = 0;

            rows.forEach(row => {
                const type = row.getAttribute('data-type') || '';
                const text = row.textContent.toLowerCase();
                
                const matchesFilter = currentFilter === 'all' || type === currentFilter;
                const matchesSearch = searchTerm === '' || text.includes(searchTerm);
                
                if (matchesFilter && matchesSearch) {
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
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addSchoolModal');
            const editModal = document.getElementById('editSchoolModal');
            if (event.target == addModal) {
                closeAddSchoolModal();
            }
            if (event.target == editModal) {
                closeEditSchoolModal();
            }
        }
    </script>
</body>
</html>
