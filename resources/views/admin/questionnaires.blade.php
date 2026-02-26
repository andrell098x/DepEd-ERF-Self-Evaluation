<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Questionnaires - DepEd System</title>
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
                        <a href="{{ route('admin.questionnaires') }}" class="dropdown-item active">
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
                <h1 class="content-title">Questionnaire Management</h1>
                <p class="content-subtitle">Manage evaluation questionnaires</p>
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
                        @foreach($categories->unique('name') as $category)
                            <option value="{{ $category->name }}" {{ request('category') == $category->name ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-dropdown">
                    <label>Position:</label>
                    <select id="positionFilter" onchange="applyFilters()">
                        <option value="">All Positions</option>
                        @foreach($positions as $position)
                            <option value="{{ $position->title }}" {{ request('position') == $position->title ? 'selected' : '' }}>{{ $position->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search questions..." onkeyup="applyFilters()" value="{{ request('search') }}">
                </div>
            </div>
            
            <!-- Questionnaires List -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Questions</h3>
                    <button class="btn-add" onclick="openAddQuestionnaireModal()">+ Add Question</button>
                </div>
                <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                    <table>
                        <thead style="position: sticky; top: 0; background: white; z-index: 1;">
                            <tr>
                                <th>Question</th>
                                <th>Category</th>
                                <th>Position</th>
                                <th>Required</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="questionsTableBody">
                            @forelse($questionnaires as $questionnaire)
                            <tr data-category="{{ $questionnaire->category }}" data-position="{{ $questionnaire->position }}">
                                <td>{{ $questionnaire->title }}</td>
                                <td>
                                    <div>{{ $questionnaire->category }}</div>
                                    @if($questionnaire->evaluationCategory && $questionnaire->evaluationCategory->description)
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; margin-top: 4px;" title="{{ $questionnaire->evaluationCategory->description }}">
                                            <small style="color: #718096;">({{ $questionnaire->evaluationCategory->description }})</small>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $questionnaire->position }}</td>
                                <td>
                                    @if($questionnaire->required == 'YES')
                                        <span style="display: inline-block; padding: 4px 12px; background-color: #fed7d7; color: #742a2a; border-radius: 12px; font-size: 12px; font-weight: 600;">YES</span>
                                    @else
                                        <span style="display: inline-block; padding: 4px 12px; background-color: #e2e8f0; color: #4a5568; border-radius: 12px; font-size: 12px; font-weight: 600;">NO</span>
                                    @endif
                                </td>
                                <td>
                                    <button class="action-btn btn-edit" onclick='editQuestion(@json($questionnaire))'>Edit</button>
                                    <button class="action-btn btn-delete" onclick="deleteQuestion({{ $questionnaire->id }})">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr id="noDataRow">
                                <td colspan="5" style="text-align: center; padding: 40px; color: #718096;">
                                    No questions created yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Question Modal -->
    <div id="addQuestionnaireModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Question</h2>
                <span class="close-btn" onclick="closeAddQuestionnaireModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.questionnaires.store') }}" id="addQuestionForm">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_category" id="add_filter_category" value="{{ request('category') }}">
                    <input type="hidden" name="filter_position" id="add_filter_position" value="{{ request('position') }}">
                    <input type="hidden" name="filter_search" id="add_filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>Question <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="Enter question">
                    </div>

                    <div class="form-group">
                        <label>Category <span style="color: #e53e3e;">*</span></label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}@if($category->description && trim($category->description) !== '') ({{ strlen($category->description) > 50 ? substr($category->description, 0, 50) . '...' : $category->description }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Position <span style="color: #e53e3e;">*</span></label>
                        <select name="position" required>
                            <option value="">Select Position</option>
                            @foreach($positions as $position)
                                <option value="{{ $position->id }}" {{ old('position') == $position->id ? 'selected' : '' }}>{{ $position->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Required <span style="color: #e53e3e;">*</span></label>
                        <select name="required" required>
                            <option value="">Select Option</option>
                            <option value="YES" {{ old('required') == 'YES' ? 'selected' : '' }}>YES</option>
                            <option value="NO" {{ old('required') == 'NO' ? 'selected' : '' }}>NO</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeAddQuestionnaireModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Add Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Question Modal -->
    <div id="editQuestionModal" class="modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Question</h2>
                <span class="close-btn" onclick="closeEditQuestionModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form method="POST" id="editQuestionForm">
                    @csrf
                    
                    <!-- Hidden fields to preserve filters -->
                    <input type="hidden" name="filter_category" id="edit_filter_category" value="{{ request('category') }}">
                    <input type="hidden" name="filter_position" id="edit_filter_position" value="{{ request('position') }}">
                    <input type="hidden" name="filter_search" id="edit_filter_search" value="{{ request('search') }}">
                    
                    <div class="form-group">
                        <label>Question <span style="color: #e53e3e;">*</span></label>
                        <input type="text" name="title" id="edit_question_title" required placeholder="Enter question">
                    </div>

                    <div class="form-group">
                        <label>Category <span style="color: #e53e3e;">*</span></label>
                        <select name="category" id="edit_question_category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}@if($category->description && trim($category->description) !== '') ({{ strlen($category->description) > 50 ? substr($category->description, 0, 50) . '...' : $category->description }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Position <span style="color: #e53e3e;">*</span></label>
                        <select name="position" id="edit_question_position" required>
                            <option value="">Select Position</option>
                            @foreach($positions as $position)
                                <option value="{{ $position->id }}">{{ $position->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Required <span style="color: #e53e3e;">*</span></label>
                        <select name="required" id="edit_question_required" required>
                            <option value="">Select Option</option>
                            <option value="YES">YES</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" onclick="closeEditQuestionModal()">Cancel</button>
                        <button type="submit" class="btn-submit">Update Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddQuestionnaireModal() {
            // Preserve current filter values
            const urlParams = new URLSearchParams(window.location.search);
            document.getElementById('add_filter_category').value = urlParams.get('category') || '';
            document.getElementById('add_filter_position').value = urlParams.get('position') || '';
            document.getElementById('add_filter_search').value = urlParams.get('search') || '';
            
            document.getElementById('addQuestionnaireModal').style.display = 'flex';
        }

        function closeAddQuestionnaireModal() {
            document.getElementById('addQuestionnaireModal').style.display = 'none';
        }

        function editQuestion(question) {
            document.getElementById('edit_question_title').value = question.title;
            document.getElementById('edit_question_category').value = question.evaluation_category_id || '';
            document.getElementById('edit_question_position').value = question.position_id || '';
            document.getElementById('edit_question_required').value = question.required || 'NO';
            
            // Preserve current filter values
            const urlParams = new URLSearchParams(window.location.search);
            document.getElementById('edit_filter_category').value = urlParams.get('category') || '';
            document.getElementById('edit_filter_position').value = urlParams.get('position') || '';
            document.getElementById('edit_filter_search').value = urlParams.get('search') || '';
            
            document.getElementById('editQuestionForm').action = '/admin/questionnaires/' + question.id + '/update';
            document.getElementById('editQuestionModal').style.display = 'flex';
        }

        function closeEditQuestionModal() {
            document.getElementById('editQuestionModal').style.display = 'none';
        }

        function deleteQuestion(id) {
            if (!confirm('Are you sure you want to delete this question?')) {
                return;
            }
            
            // Create form with current filter parameters
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/questionnaires/' + id;
            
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
            if (urlParams.get('position')) {
                const positionField = document.createElement('input');
                positionField.type = 'hidden';
                positionField.name = 'filter_position';
                positionField.value = urlParams.get('position');
                form.appendChild(positionField);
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
            const positionFilter = document.getElementById('positionFilter').value.toLowerCase();
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#questionsTableBody tr:not(#noDataRow)');
            let visibleCount = 0;

            rows.forEach(row => {
                const category = row.getAttribute('data-category').toLowerCase();
                const position = row.getAttribute('data-position').toLowerCase();
                const text = row.textContent.toLowerCase();
                
                const matchesCategory = categoryFilter === '' || category === categoryFilter;
                const matchesPosition = positionFilter === '' || position === positionFilter;
                const matchesSearch = searchTerm === '' || text.includes(searchTerm);
                
                if (matchesCategory && matchesPosition && matchesSearch) {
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
            if (positionFilter) {
                url.searchParams.set('position', document.getElementById('positionFilter').value);
            } else {
                url.searchParams.delete('position');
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
            const addModal = document.getElementById('addQuestionnaireModal');
            const editModal = document.getElementById('editQuestionModal');
            if (event.target == addModal) {
                closeAddQuestionnaireModal();
            }
            if (event.target == editModal) {
                closeEditQuestionModal();
            }
        }
    </script>
</body>
</html>