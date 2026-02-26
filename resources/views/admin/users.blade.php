<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Users Management - DepEd System</title>
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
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
                    <a href="{{ route('admin.users') }}" class="nav-link active">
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
                <h1 class="content-title">Users Management</h1>
                <p class="content-subtitle">Manage system users and their roles</p>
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
                    <button class="filter-btn active" onclick="filterUsers('all')">Show All</button>
                    <button class="filter-btn" onclick="filterUsers('user')">Users Only</button>
                    <button class="filter-btn" onclick="filterUsers('admin')">Admins Only</button>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search by name, email, employee number..." onkeyup="searchUsers()">
                </div>
            </div>
            
            <!-- Users List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Users</h3>
                    <button class="btn-add" onclick="openAddUserModal()">+ Add User</button>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>Employee Number</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>School/Division</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            @forelse($users as $user)
                            <tr data-role="{{ $user->role }}">
                                <td>{{ $user->employee_number }}</td>
                                <td>{{ $user->first_name }} {{ $user->middle_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->school && $user->school->abbreviation ? $user->school->abbreviation : $user->school_division }}</td>
                                <td>{{ $user->contact }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge badge-admin">Admin</span>
                                    @else
                                        <span class="badge badge-user">User</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editUser(@json($user))'>Edit</button>
                                    <button class="action-btn btn-delete" onclick="deleteUser({{ $user->id }})">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr id="noDataRow">
                                <td colspan="7" style="text-align: center; padding: 40px; color: #718096;">
                                    No users found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add User Modal -->
    <div id="addUserModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New User</h2>
                <span class="close-btn" onclick="closeAddUserModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_role" value="{{ request('role') }}">
                    <input type="hidden" name="filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>Employee Number <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="employee_number" required value="{{ old('employee_number') }}">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name <span style="color: #e53e3e;">*</span></label>
                            <input type="text" name="first_name" id="add_first_name" required value="{{ old('first_name') }}">
                        </div>

                        <div class="form-group">
                            <label>Last Name <span style="color: #e53e3e;">*</span></label>
                            <input type="text" name="last_name" id="add_last_name" required value="{{ old('last_name') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" id="add_middle_name" value="{{ old('middle_name') }}">
                    </div>

                    <div class="form-group">
                        <label>School/Division <span style="color: #e53e3e;">*</span></label>
                        <select name="school_division" required>
                            <option value="">Select School/Division</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->name }}" {{ old('school_division') == $school->name ? 'selected' : '' }}>
                                    {{ $school->name }} @if($school->abbreviation)({{ $school->abbreviation }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Contact Number <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="contact" required value="{{ old('contact') }}">
                    </div>

                    <div class="form-group">
                        <label>Email <span style="color: #e53e3e;">*</span></label>
                        <input type="email" name="email" required value="{{ old('email') }}">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Password <span style="color: #e53e3e;">*</span></label>
                            <input type="password" name="password" required>
                        </div>

                        <div class="form-group">
                            <label>Confirm Password <span style="color: #e53e3e;">*</span></label>
                            <input type="password" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Role <span style="color: #e53e3e;">*</span></label>
                        <select name="role" required>
                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeAddUserModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit User</h2>
                <span class="close-btn" onclick="closeEditUserModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editUserForm">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_role" id="edit_filter_role" value="{{ request('role') }}">
                    <input type="hidden" name="filter_search" id="edit_filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>Employee Number</label>
                        <input type="text" id="edit_employee_number" readonly style="background-color: #f7fafc;">
                    </div>

                    <div class="form-group">
                        <label>First Name <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="first_name" id="edit_first_name" required>
                    </div>

                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" id="edit_middle_name">
                    </div>

                    <div class="form-group">
                        <label>Last Name <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="last_name" id="edit_last_name" required>
                    </div>

                    <div class="form-group">
                        <label>School/Division <span style="color: #e53e3e;">*</span></label>
                        <select name="school_division" id="edit_school_division" required>
                            <option value="">Select School/Division</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->name }}">
                                    {{ $school->name }} @if($school->abbreviation)({{ $school->abbreviation }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Contact Number <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="contact" id="edit_contact" required>
                    </div>

                    <div class="form-group">
                        <label>Email <span style="color: #e53e3e;">*</span></label>
                        <input type="email" name="email" id="edit_email" required>
                    </div>

                    <div class="form-group">
                        <label>Role <span style="color: #e53e3e;">*</span></label>
                        <select name="role" id="edit_role" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeEditUserModal()">Cancel</button>
                        <button type="button" class="btn-reset-password" onclick="resetPasswordFromModal()" style="background-color: #f59e0b; color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; margin-right: auto;">Reset Password</button>
                        <button type="submit" class="btn-submit">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <input type="hidden" id="current_edit_user_id" value="">
    <input type="hidden" id="current_edit_user_name" value="">

    <script>
        function openAddUserModal() {
            document.getElementById('addUserModal').style.display = 'flex';
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').style.display = 'none';
        }

        function editUser(user) {
            document.getElementById('edit_employee_number').value = user.employee_number;
            document.getElementById('edit_first_name').value = user.first_name;
            document.getElementById('edit_middle_name').value = user.middle_name || '';
            document.getElementById('edit_last_name').value = user.last_name;
            document.getElementById('edit_school_division').value = user.school_division;
            document.getElementById('edit_contact').value = user.contact;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_role').value = user.role;
            
            // Store user ID and name for password reset
            document.getElementById('current_edit_user_id').value = user.id;
            document.getElementById('current_edit_user_name').value = user.first_name + ' ' + user.last_name;
            
            // Preserve current filter values
            const urlParams = new URLSearchParams(window.location.search);
            document.getElementById('edit_filter_role').value = urlParams.get('role') || '';
            document.getElementById('edit_filter_search').value = urlParams.get('search') || '';
            
            document.getElementById('editUserForm').action = '/admin/users/' + user.id + '/update';
            document.getElementById('editUserModal').style.display = 'flex';
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').style.display = 'none';
        }

        function resetPasswordFromModal() {
            const userId = document.getElementById('current_edit_user_id').value;
            const userName = document.getElementById('current_edit_user_name').value;
            
            const newPassword = prompt('Enter new password for ' + userName + ':');
            
            if (newPassword === null) {
                return; // User cancelled
            }
            
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long.');
                return;
            }
            
            if (!confirm('Are you sure you want to reset the password for ' + userName + '?')) {
                return;
            }
            
            // Create form to submit password reset
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/' + userId + '/reset-password';
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            form.appendChild(csrfToken);
            
            // Add new password
            const passwordField = document.createElement('input');
            passwordField.type = 'hidden';
            passwordField.name = 'new_password';
            passwordField.value = newPassword;
            form.appendChild(passwordField);
            
            document.body.appendChild(form);
            form.submit();
        }

        function deleteUser(id) {
            if (!confirm('Are you sure you want to delete this user?')) {
                return;
            }
            
            // Create form with current filter parameters
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/users/' + id;
            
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
            
            // Add filter parameters - users page uses button-based filters
            if (currentFilter && currentFilter !== 'all') {
                const roleField = document.createElement('input');
                roleField.type = 'hidden';
                roleField.name = 'filter_role';
                roleField.value = currentFilter;
                form.appendChild(roleField);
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

        function filterUsers(role) {
            currentFilter = role;
            
            // Update active button
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            applyFilters();
        }

        function searchUsers() {
            applyFilters();
        }

        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#usersTableBody tr:not(#noDataRow)');
            let visibleCount = 0;

            rows.forEach(row => {
                const role = row.getAttribute('data-role') || '';
                const text = row.textContent.toLowerCase();
                
                const matchesFilter = currentFilter === 'all' || role === currentFilter;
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
            const addModal = document.getElementById('addUserModal');
            const editModal = document.getElementById('editUserModal');
            if (event.target == addModal) {
                closeAddUserModal();
            }
            if (event.target == editModal) {
                closeEditUserModal();
            }
        }

        // Function to capitalize first letter of each word
        function capitalizeWords(input) {
            if (!input) return;
            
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

        // Apply to name fields in Add User modal
        capitalizeWords(document.getElementById('add_first_name'));
        capitalizeWords(document.getElementById('add_last_name'));
        capitalizeWords(document.getElementById('add_middle_name'));

        // Apply to name fields in Edit User modal
        capitalizeWords(document.getElementById('edit_first_name'));
        capitalizeWords(document.getElementById('edit_last_name'));
        capitalizeWords(document.getElementById('edit_middle_name'));
    </script>
</body>
</html>
