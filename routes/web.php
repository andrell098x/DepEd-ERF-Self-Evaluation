<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        // Redirect based on user role
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }
    return redirect()->route('login');
});
Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/login', [UserController::class, 'loginUser'])->name('login.store');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/register', function () {
    $schools = \App\Models\School::orderBy('name')->get();
    return view('auth.register', compact('schools'));
})->name('register');
Route::post('/register', [UserController::class, 'registerUser'])->name('register.store');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $evaluations = \App\Models\Evaluation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(20)
            ->get();
        
        $totalEvaluations = \App\Models\Evaluation::where('user_id', Auth::id())->count();
        $passedEvaluations = \App\Models\Evaluation::where('user_id', Auth::id())->where('overall_passed', true)->count();
        $failedEvaluations = \App\Models\Evaluation::where('user_id', Auth::id())->where('overall_passed', false)->count();
        
        return view('user.dashboard', compact('evaluations', 'totalEvaluations', 'passedEvaluations', 'failedEvaluations'));
    })->name('dashboard');
    
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [UserController::class, 'updatePassword'])->name('password.update');
    
    // Evaluation routes
    Route::get('/evaluation/start', function () {
        $positions = \App\Models\Position::orderBy('category')->orderBy('title')->get();
        $positionCategories = \App\Models\PositionCategory::orderBy('name')->get();
        return view('user.evaluation', compact('positions', 'positionCategories'));
    })->name('evaluation.start');
    
    Route::post('/evaluation/submit', function (Illuminate\Http\Request $request) {
        $request->validate([
            'target_position' => 'required|string',
        ]);
        
        // Store the selected position in session
        session(['target_position' => $request->target_position]);
        
        // Redirect to evaluation form
        return redirect()->route('evaluation.form');
    })->name('evaluation.submit');
    
    Route::get('/evaluation/form', function () {
        // Check if position is selected
        if (!session('target_position')) {
            return redirect()->route('evaluation.start')->with('error', 'Please select a target position first.');
        }
        
        $targetPosition = session('target_position');
        
        // Define category order
        $categoryOrder = ['Education', 'Experience', 'Training', 'Eligibility'];
        
        // Get questions for the selected position with category relationship, sorted by required (YES first) then title
        $allQuestions = \App\Models\Questionnaire::with('evaluationCategory')
            ->where('position', $targetPosition)
            ->orderByRaw("CASE WHEN required = 'YES' THEN 0 ELSE 1 END")
            ->orderBy('title')
            ->get()
            ->groupBy('category');
        
        // Get category descriptions - use first question's category for each group
        $categoryDescriptions = [];
        foreach ($allQuestions as $category => $categoryQuestions) {
            $firstQuestion = $categoryQuestions->first();
            if ($firstQuestion && $firstQuestion->evaluationCategory) {
                $categoryDescriptions[$category] = $firstQuestion->evaluationCategory->description;
            }
        }
        
        // Sort categories by defined order
        $questions = collect();
        foreach ($categoryOrder as $category) {
            if ($allQuestions->has($category)) {
                $questions->put($category, $allQuestions->get($category));
            }
        }
        
        // Add any remaining categories not in the predefined order
        foreach ($allQuestions as $category => $categoryQuestions) {
            if (!in_array($category, $categoryOrder)) {
                $questions->put($category, $categoryQuestions);
            }
        }
        
        return view('user.evaluation-form', compact('targetPosition', 'questions', 'categoryDescriptions'));
    })->name('evaluation.form');
    
    Route::post('/evaluation/save', function (Illuminate\Http\Request $request) {
        $request->validate([
            'target_position' => 'required|string',
        ]);
        
        $targetPosition = $request->target_position;
        $userId = Auth::id();
        
        // Get all questions for this position grouped by category
        $allQuestions = \App\Models\Questionnaire::where('position', $targetPosition)->get()->groupBy('category');
        
        // Evaluate each category
        $categoryResults = [];
        $overallPassed = true;
        
        foreach ($allQuestions as $category => $questions) {
            $requiredQuestions = $questions->where('required', 'YES');
            $optionalQuestions = $questions->where('required', 'NO');
            
            $requiredCount = $requiredQuestions->count();
            $optionalCount = $optionalQuestions->count();
            
            $requiredChecked = 0;
            $optionalChecked = 0;
            
            // Count how many required questions were checked
            foreach ($requiredQuestions as $question) {
                if ($request->has('question_' . $question->id)) {
                    $requiredChecked++;
                }
            }
            
            // Count how many optional questions were checked
            foreach ($optionalQuestions as $question) {
                if ($request->has('question_' . $question->id)) {
                    $optionalChecked++;
                }
            }
            
            // Category passes if:
            // 1. All required questions are checked
            // 2. At least one optional question is checked (if there are optional questions)
            $allRequiredChecked = ($requiredCount == 0) || ($requiredChecked == $requiredCount);
            $atLeastOneOptionalChecked = ($optionalCount == 0) || ($optionalChecked >= 1);
            
            $categoryPassed = $allRequiredChecked && $atLeastOneOptionalChecked;
            
            $categoryResults[$category] = [
                'passed' => $categoryPassed,
                'required_count' => $requiredCount,
                'required_checked' => $requiredChecked,
                'optional_count' => $optionalCount,
                'optional_checked' => $optionalChecked,
            ];
            
            // If any category fails, overall fails
            if (!$categoryPassed) {
                $overallPassed = false;
            }
        }
        
        // Collect all responses
        $responses = [];
        foreach ($allQuestions as $category => $questions) {
            foreach ($questions as $question) {
                $responses['question_' . $question->id] = $request->has('question_' . $question->id);
            }
        }
        
        // Save evaluation to database
        $evaluation = \App\Models\Evaluation::create([
            'user_id' => $userId,
            'target_position' => $targetPosition,
            'responses' => $responses,
            'category_results' => $categoryResults,
            'overall_passed' => $overallPassed,
        ]);
        
        // Redirect to results page
        return redirect()->route('evaluation.results', $evaluation->id);
    })->name('evaluation.save');
    
    Route::get('/evaluation/results/{id}', function ($id) {
        $evaluation = \App\Models\Evaluation::with('user')->findOrFail($id);
        
        // Make sure the user can only view their own evaluation
        if ($evaluation->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }
        
        return view('user.evaluation-results', compact('evaluation'));
    })->name('evaluation.results');
});

// Admin routes (require authentication and admin role)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admindashboard', function () {
        $totalUsers = \App\Models\User::count();
        $completedEvaluations = \App\Models\Evaluation::count();
        
        // Count passed and failed evaluations
        $passedEvaluations = \App\Models\Evaluation::where('overall_passed', true)->count();
        $failedEvaluations = \App\Models\Evaluation::where('overall_passed', false)->count();
        
        // Recent evaluations (fetch up to 20, but display in scrollable container)
        $recentEvaluations = \App\Models\Evaluation::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        // Recent users (fetch up to 20, but display in scrollable container)
        $recentUsers = \App\Models\User::orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'completedEvaluations',
            'passedEvaluations',
            'failedEvaluations',
            'recentEvaluations',
            'recentUsers'
        ));
    })->name('admin.dashboard');
    
    Route::get('/admin/evaluation-records', function () {
        $evaluations = \App\Models\Evaluation::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.evaluation-records', compact('evaluations'));
    })->name('admin.evaluation-records');
    
    Route::get('/admin/evaluation-records/{id}', function ($id) {
        $evaluation = \App\Models\Evaluation::with('user')->findOrFail($id);
        return view('admin.evaluation-view', compact('evaluation'));
    })->name('admin.evaluation-view');
    
    Route::get('/admin/users', function () {
        $users = \App\Models\User::with('school')->orderBy('created_at', 'desc')->get();
        $schools = \App\Models\School::orderBy('name')->get();
        return view('admin.users', compact('users', 'schools'));
    })->name('admin.users');
    
    Route::post('/admin/users/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'employee_number' => 'required|unique:users,employee_number',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'school_division' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        try {
            \App\Models\User::create([
                'employee_number' => $request->employee_number,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'school_division' => $request->school_division,
                'contact' => $request->contact,
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_role')) {
                $queryParams['role'] = $request->filter_role;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.users', $queryParams)->with('success', 'User added successfully!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to add user. Please try again.'])->withInput();
        }
    })->name('admin.users.store');
    
    Route::get('/admin/users/{id}/edit', function ($id) {
        $user = \App\Models\User::findOrFail($id);
        return response()->json($user);
    })->name('admin.users.edit');
    
    Route::post('/admin/users/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $user = \App\Models\User::findOrFail($id);
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'school_division' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:user,admin',
        ]);

        try {
            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->middle_name,
                'school_division' => $request->school_division,
                'contact' => $request->contact,
                'email' => $request->email,
                'role' => $request->role,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_role')) {
                $queryParams['role'] = $request->filter_role;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.users', $queryParams)->with('success', 'User updated successfully!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update user. Please try again.']);
        }
    })->name('admin.users.update');
    
    Route::delete('/admin/users/{id}', function ($id, Illuminate\Http\Request $request) {
        try {
            $user = \App\Models\User::findOrFail($id);
            $userName = $user->first_name . ' ' . $user->last_name;
            $user->delete();
            
            // Build redirect URL with preserved filters
            $redirectUrl = route('admin.users');
            $params = [];
            if ($request->filter_role) $params['role'] = $request->filter_role;
            if ($request->filter_search) $params['search'] = $request->filter_search;
            if (!empty($params)) {
                $redirectUrl .= '?' . http_build_query($params);
            }
            
            return redirect($redirectUrl)->with('success', 'User "' . $userName . '" deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete user.']);
        }
    })->name('admin.users.delete');
    
    Route::post('/admin/users/{id}/reset-password', function ($id, Illuminate\Http\Request $request) {
        $request->validate([
            'new_password' => 'required|string|min:8',
        ]);
        
        try {
            $user = \App\Models\User::findOrFail($id);
            $userName = $user->first_name . ' ' . $user->last_name;
            
            $user->update([
                'password' => Hash::make($request->new_password),
            ]);
            
            return redirect()->route('admin.users')->with('success', 'Password for "' . $userName . '" has been reset successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to reset password. Please try again.']);
        }
    })->name('admin.users.reset-password');
    
    Route::get('/admin/evaluations', function () {
        return view('admin.evaluations');
    })->name('admin.evaluations');
    
    Route::get('/admin/reports', function () {
        return view('admin.reports');
    })->name('admin.reports');
    
    Route::get('/admin/schools', function () {
        $schools = \App\Models\School::orderBy('name')->get();
        return view('admin.schools', compact('schools'));
    })->name('admin.schools');
    
    Route::get('/admin/position-categories', function () {
        $categories = \App\Models\PositionCategory::orderBy('name')->get();
        return view('admin.position-categories', compact('categories'));
    })->name('admin.position-categories');
    
    Route::get('/admin/questionnaires', function () {
        $questionnaires = \App\Models\Questionnaire::with('evaluationCategory')->orderBy('position')->orderBy('title')->get();
        
        $categories = \App\Models\EvaluationCategory::orderBy('name')->get();
        $positions = \App\Models\Position::orderBy('title')->get();
        return view('admin.questionnaires', compact('questionnaires', 'categories', 'positions'));
    })->name('admin.questionnaires');
    
    Route::post('/admin/questionnaires/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|exists:evaluation_categories,id',
            'position' => 'required|exists:positions,id',
            'required' => 'required|in:YES,NO',
        ]);

        // Get the category and position from IDs
        $category = \App\Models\EvaluationCategory::findOrFail($request->category);
        $position = \App\Models\Position::findOrFail($request->position);

        // Check if the same question already exists for the same position AND category
        $existingQuestion = \App\Models\Questionnaire::where('title', $request->title)
            ->where('position_id', $request->position)
            ->where('evaluation_category_id', $request->category)
            ->first();

        if ($existingQuestion) {
            return back()->withErrors(['error' => 'This question already exists for the selected position "' . $position->title . '" in the "' . $category->name . '" category.'])->withInput();
        }

        try {
            \App\Models\Questionnaire::create([
                'title' => $request->title,
                'category' => $category->name,
                'evaluation_category_id' => $request->category,
                'position' => $position->title,
                'position_id' => $request->position,
                'required' => $request->required,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_category')) {
                $queryParams['category'] = $request->filter_category;
            }
            if ($request->has('filter_position')) {
                $queryParams['position'] = $request->filter_position;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.questionnaires', $queryParams)->with('success', 'Question "' . $request->title . '" added successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to add question. Please try again.'])->withInput();
        }
    })->name('admin.questionnaires.store');
    
    Route::post('/admin/questionnaires/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $questionnaire = \App\Models\Questionnaire::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|exists:evaluation_categories,id',
            'position' => 'required|exists:positions,id',
            'required' => 'required|in:YES,NO',
        ]);

        // Get the category and position from IDs
        $category = \App\Models\EvaluationCategory::findOrFail($request->category);
        $position = \App\Models\Position::findOrFail($request->position);

        // Check if the same question already exists for the same position AND category (excluding current record)
        $existingQuestion = \App\Models\Questionnaire::where('title', $request->title)
            ->where('position_id', $request->position)
            ->where('evaluation_category_id', $request->category)
            ->where('id', '!=', $id)
            ->first();

        if ($existingQuestion) {
            return back()->withErrors(['error' => 'This question already exists for the selected position "' . $position->title . '" in the "' . $category->name . '" category.']);
        }

        try {
            $questionnaire->update([
                'title' => $request->title,
                'category' => $category->name,
                'evaluation_category_id' => $request->category,
                'position' => $position->title,
                'position_id' => $request->position,
                'required' => $request->required,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_category')) {
                $queryParams['category'] = $request->filter_category;
            }
            if ($request->has('filter_position')) {
                $queryParams['position'] = $request->filter_position;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.questionnaires', $queryParams)->with('success', 'Question "' . $request->title . '" updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update question. Please try again.']);
        }
    })->name('admin.questionnaires.update');
    
    Route::delete('/admin/questionnaires/{id}', function ($id, Illuminate\Http\Request $request) {
        try {
            $questionnaire = \App\Models\Questionnaire::findOrFail($id);
            $questionnaireTitle = $questionnaire->title;
            $questionnaire->delete();
            
            // Build redirect URL with preserved filters
            $redirectUrl = route('admin.questionnaires');
            $params = [];
            if ($request->filter_category) $params['category'] = $request->filter_category;
            if ($request->filter_position) $params['position'] = $request->filter_position;
            if ($request->filter_search) $params['search'] = $request->filter_search;
            if (!empty($params)) {
                $redirectUrl .= '?' . http_build_query($params);
            }
            
            return redirect($redirectUrl)->with('success', 'Questionnaire "' . $questionnaireTitle . '" deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete questionnaire.']);
        }
    })->name('admin.questionnaires.delete');
    
    Route::get('/admin/evaluation-categories', function () {
        $categories = \App\Models\EvaluationCategory::orderBy('name')->get();
        return view('admin.evaluation-categories', compact('categories'));
    })->name('admin.evaluation-categories');
    
    Route::post('/admin/evaluation-categories/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Check if the same name AND description combination already exists
        $query = \App\Models\EvaluationCategory::where('name', $request->name);
        
        if ($request->description) {
            $query->where('description', $request->description);
        } else {
            $query->whereNull('description');
        }
        
        $existingCategory = $query->first();

        if ($existingCategory) {
            return back()->withErrors(['error' => 'A category with this name and description already exists.'])->withInput();
        }

        try {
            \App\Models\EvaluationCategory::create([
                'name' => $request->name,
                'description' => $request->description ?: null,
            ]);

            return redirect()->route('admin.evaluation-categories')->with('success', 'Category "' . $request->name . '" added successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to add category: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to add category: ' . $e->getMessage()])->withInput();
        }
    })->name('admin.evaluation-categories.store');
    
    Route::post('/admin/evaluation-categories/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $category = \App\Models\EvaluationCategory::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Check if the same name AND description combination already exists (excluding current record)
        $query = \App\Models\EvaluationCategory::where('name', $request->name)
            ->where('id', '!=', $id);
        
        if ($request->description) {
            $query->where('description', $request->description);
        } else {
            $query->whereNull('description');
        }
        
        $existingCategory = $query->first();

        if ($existingCategory) {
            return back()->withErrors(['error' => 'A category with this name and description already exists.']);
        }

        try {
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
            ]);

            return redirect()->route('admin.evaluation-categories')->with('success', 'Category updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update category. Please try again.']);
        }
    })->name('admin.evaluation-categories.update');
    
    Route::delete('/admin/evaluation-categories/{id}', function ($id) {
        try {
            $category = \App\Models\EvaluationCategory::findOrFail($id);
            $categoryName = $category->name;
            $category->delete();
            return redirect()->route('admin.evaluation-categories')->with('success', 'Category "' . $categoryName . '" deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete category.']);
        }
    })->name('admin.evaluation-categories.delete');
    
    Route::post('/admin/position-categories/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255|unique:position_categories,name',
        ]);

        try {
            \App\Models\PositionCategory::create([
                'name' => $request->name,
            ]);

            return redirect()->route('admin.position-categories')->with('success', 'Category added successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to add category. Please try again.'])->withInput();
        }
    })->name('admin.position-categories.store');
    
    Route::post('/admin/position-categories/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $category = \App\Models\PositionCategory::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:position_categories,name,' . $id,
        ]);

        try {
            $category->update([
                'name' => $request->name,
            ]);

            return redirect()->route('admin.position-categories')->with('success', 'Category updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update category. Please try again.']);
        }
    })->name('admin.position-categories.update');
    
    Route::delete('/admin/position-categories/{id}', function ($id) {
        try {
            $category = \App\Models\PositionCategory::findOrFail($id);
            $category->delete();
            return redirect()->route('admin.position-categories')->with('success', 'Category deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete category.']);
        }
    })->name('admin.position-categories.delete');
    
    Route::post('/admin/schools/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'name' => 'required|string|max:255|unique:schools,name',
            'abbreviation' => 'nullable|string|max:50',
            'division' => 'required|string|in:School,Division',
        ]);

        try {
            \App\Models\School::create([
                'name' => $request->name,
                'abbreviation' => $request->abbreviation,
                'division' => $request->division,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_type')) {
                $queryParams['type'] = $request->filter_type;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.schools', $queryParams)->with('success', 'School/Division added successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to add school/division. Please try again.'])->withInput();
        }
    })->name('admin.schools.store');
    
    Route::get('/admin/schools/{id}/edit', function ($id) {
        $school = \App\Models\School::findOrFail($id);
        return view('admin.schools-edit', compact('school'));
    })->name('admin.schools.edit');
    
    Route::post('/admin/schools/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $school = \App\Models\School::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:schools,name,' . $id,
            'abbreviation' => 'nullable|string|max:50',
            'division' => 'required|string|in:School,Division',
        ]);

        try {
            $school->update([
                'name' => $request->name,
                'abbreviation' => $request->abbreviation,
                'division' => $request->division,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_type')) {
                $queryParams['type'] = $request->filter_type;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.schools', $queryParams)->with('success', 'School/Division updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update school/division. Please try again.']);
        }
    })->name('admin.schools.update');
    
    Route::delete('/admin/schools/{id}', function ($id, Illuminate\Http\Request $request) {
        try {
            $school = \App\Models\School::findOrFail($id);
            $school->delete();
            
            // Build redirect URL with preserved filters
            $redirectUrl = route('admin.schools');
            $params = [];
            if ($request->filter_type) $params['type'] = $request->filter_type;
            if ($request->filter_search) $params['search'] = $request->filter_search;
            if (!empty($params)) {
                $redirectUrl .= '?' . http_build_query($params);
            }
            
            return redirect($redirectUrl)->with('success', 'School deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete school.']);
        }
    })->name('admin.schools.delete');
    
    Route::get('/admin/positions', function () {
        $positions = \App\Models\Position::orderBy('category')->orderBy('title')->get();
        $categories = \App\Models\PositionCategory::orderBy('name')->get();
        return view('admin.positions', compact('positions', 'categories'));
    })->name('admin.positions');
    
    Route::post('/admin/positions/store', function (Illuminate\Http\Request $request) {
        $request->validate([
            'title' => 'required|string|max:255|unique:positions,title',
            'category' => 'required|string|max:255',
        ]);

        try {
            \App\Models\Position::create([
                'title' => $request->title,
                'category' => $request->category,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_category')) {
                $queryParams['category'] = $request->filter_category;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.positions', $queryParams)->with('success', 'Position added successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to add position. Please try again.'])->withInput();
        }
    })->name('admin.positions.store');
    
    Route::get('/admin/positions/{id}/edit', function ($id) {
        $position = \App\Models\Position::findOrFail($id);
        return view('admin.positions-edit', compact('position'));
    })->name('admin.positions.edit');
    
    Route::post('/admin/positions/{id}/update', function (Illuminate\Http\Request $request, $id) {
        $position = \App\Models\Position::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255|unique:positions,title,' . $id,
            'category' => 'required|string|max:255',
        ]);

        try {
            $position->update([
                'title' => $request->title,
                'category' => $request->category,
            ]);

            // Preserve filter parameters in redirect
            $queryParams = [];
            if ($request->has('filter_category')) {
                $queryParams['category'] = $request->filter_category;
            }
            if ($request->has('filter_search')) {
                $queryParams['search'] = $request->filter_search;
            }

            return redirect()->route('admin.positions', $queryParams)->with('success', 'Position updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update position. Please try again.']);
        }
    })->name('admin.positions.update');
    
    Route::delete('/admin/positions/{id}', function ($id, Illuminate\Http\Request $request) {
        try {
            $position = \App\Models\Position::findOrFail($id);
            $position->delete();
            
            // Build redirect URL with preserved filters
            $redirectUrl = route('admin.positions');
            $params = [];
            if ($request->filter_category) $params['category'] = $request->filter_category;
            if ($request->filter_search) $params['search'] = $request->filter_search;
            if (!empty($params)) {
                $redirectUrl .= '?' . http_build_query($params);
            }
            
            return redirect($redirectUrl)->with('success', 'Position deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete position.']);
        }
    })->name('admin.positions.delete');
    
    Route::get('/admin/settings', function () {
        return view('admin.settings');
    })->name('admin.settings');
});