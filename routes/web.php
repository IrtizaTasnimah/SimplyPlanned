<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    // Validate the login credentials
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Attempt to authenticate the user
    if (auth()->attempt($credentials, $request->filled('remember'))) {
        // Authentication successful, regenerate session
        $request->session()->regenerate();
        
        // Redirect to dashboard
        return redirect()->route('dashboard');
    } else {
        // Authentication failed, redirect back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
})->name('login.submit');

// Removed old project route - now using /projects with ProjectController

Route::get('/add-project', function () {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    return view('add-project');
})->name('add-project');

// Test route for role dropdown without authentication
Route::get('/test-project-form', function () {
    return view('add-project');
})->name('test-project-form');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', function (\Illuminate\Http\Request $request) {
    // Set runtime PHP configuration for file uploads
    ini_set('upload_max_filesize', '5M');
    ini_set('post_max_size', '10M');
    ini_set('memory_limit', '256M');
    ini_set('max_execution_time', 300);
    
    // First check if email already exists (without unique validation rule to get custom message)
    $emailExists = \App\Models\User::where('email', $request->email)->exists();
    if ($emailExists) {
        return redirect()->route('register')->withErrors(['email' => 'Already registered'])->withInput();
    }

    // Validate input to match the form fields
    $validated = $request->validate([
        'firstName' => 'required|string|max:255',
        'nickname' => 'nullable|string|max:255',
        'lastName' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:20',
        'password' => 'required|string|min:6',
        'confirmPassword' => 'required|string|same:password',
        'profile_picture' => 'nullable|image|max:2048', // 2MB max to match PHP settings
    ]);

    // Trim all name fields
    $validated['firstName'] = trim($validated['firstName']);
    $validated['lastName'] = trim($validated['lastName']);
    if (isset($validated['nickname'])) {
        $validated['nickname'] = trim($validated['nickname']);
    }

    // Combine first and last name (no nickname in name field)
    $fullName = $validated['firstName'] . ' ' . $validated['lastName'];

    // Handle profile picture upload during registration
    $profilePicturePath = null;
    if ($request->hasFile('profile_picture')) {
        try {
            $profilePicture = $request->file('profile_picture');
            
            // Check if file upload had errors
            $uploadError = $profilePicture->getError();
            if ($uploadError !== UPLOAD_ERR_OK) {
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini (currently ' . ini_get('upload_max_filesize') . ').',
                    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                    UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
                ];
                
                $message = $errorMessages[$uploadError] ?? 'Unknown upload error occurred.';
                return redirect()->route('register')
                               ->withErrors(['profile_picture' => $message])
                               ->withInput();
            }
            
            // Validate file
            if (!$profilePicture->isValid()) {
                return redirect()->route('register')
                               ->withErrors(['profile_picture' => 'The uploaded file is not valid.'])
                               ->withInput();
            }
            
            // Check file type
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower($profilePicture->getClientOriginalExtension());
            if (!in_array($extension, $allowedTypes)) {
                return redirect()->route('register')
                               ->withErrors(['profile_picture' => 'The profile picture must be a file of type: ' . implode(', ', $allowedTypes) . '.'])
                               ->withInput();
            }
            
            // Create uploads directory if it doesn't exist
            $uploadPath = public_path('uploads/profiles');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Generate unique filename
            $fileName = uniqid() . '_' . time() . '.' . $extension;
            
            // Move file to uploads directory
            $profilePicture->move($uploadPath, $fileName);
            $profilePicturePath = 'uploads/profiles/' . $fileName;
            
        } catch (\Exception $e) {
            return redirect()->route('register')
                           ->withErrors(['profile_picture' => 'Error uploading profile picture: ' . $e->getMessage()])
                           ->withInput();
        }
    }
    
    // Create user
    $user = \App\Models\User::create([
        'name' => $fullName,
        'first_name' => $validated['firstName'],
        'last_name' => $validated['lastName'],
        'nickname' => $validated['nickname'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'password' => bcrypt($validated['password']),
        'profile_picture' => $profilePicturePath,
    ]);

    // Log the user in
    auth()->login($user);

    // Redirect to welcome page
    return redirect()->route('welcome');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

// Reports route - Use ReportController for consistent logic
Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports')->middleware('auth');

// Profile route
Route::get('/profile', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    return view('profile', compact('user'));
})->name('profile')->middleware('auth');

Route::get('/projects', [App\Http\Controllers\ProjectController::class, 'index'])->name('projects.index')->middleware('auth');
// Backward compatibility alias for old route name
Route::get('/projects-legacy', [App\Http\Controllers\ProjectController::class, 'index'])->name('projects')->middleware('auth');
Route::get('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'show'])->name('projects.show')->middleware('auth');
Route::get('/projects/{project}/edit', [App\Http\Controllers\ProjectController::class, 'edit'])->name('projects.edit')->middleware('auth');
Route::put('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'update'])->name('projects.update')->middleware('auth');
Route::delete('/projects/{project}', [App\Http\Controllers\ProjectController::class, 'destroy'])->name('projects.destroy')->middleware('auth');

// Project member management routes
Route::put('/projects/{project}/members/{member}/role', [App\Http\Controllers\ProjectController::class, 'updateMemberRole'])->name('projects.updateMemberRole')->middleware('auth');
Route::delete('/projects/{project}/members/{member}', [App\Http\Controllers\ProjectController::class, 'removeMember'])->name('projects.removeMember')->middleware('auth');

// Project status update
Route::patch('/projects/{id}/status', [App\Http\Controllers\ProjectController::class, 'updateStatus'])->name('projects.updateStatus')->middleware('auth');

// Project timer controls
Route::post('/projects/{id}/pause-timer', [App\Http\Controllers\ProjectController::class, 'pauseTimer'])->name('projects.pauseTimer')->middleware('auth');
Route::post('/projects/{id}/resume-timer', [App\Http\Controllers\ProjectController::class, 'resumeTimer'])->name('projects.resumeTimer')->middleware('auth');

// Debug route to check calendar data
Route::get('/debug-calendar', function () {
    if (!auth()->check()) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $user = auth()->user();
    
    // Get tasks with deadlines for the current user
    $tasks = \App\Models\Task::where('user_id', $user->id)
        ->whereNotNull('due_date')
        ->with('project')
        ->get(['id', 'title', 'due_date', 'priority', 'status', 'project_id', 'task_type', 'user_id']);

    // Get projects with deadlines for the current user
    $projects = \App\Models\Project::where('user_id', $user->id)
        ->whereNotNull('end_date')
        ->get(['id', 'name', 'start_date', 'end_date', 'priority', 'status', 'type', 'user_id']);

    return response()->json([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'tasks_count' => $tasks->count(),
        'projects_count' => $projects->count(),
        'tasks' => $tasks->toArray(),
        'projects' => $projects->toArray()
    ]);
})->name('debug-calendar')->middleware('auth');

// Auth test route
Route::get('/auth-test', function () {
    return view('auth-test');
})->name('auth-test');

// Simple calendar test route
Route::get('/calendar-test', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    
    $tasks = \App\Models\Task::where('user_id', $user->id)->whereNotNull('due_date')->get();
    $projects = \App\Models\Project::where('user_id', $user->id)
                 ->where(function($query) {
                     $query->whereNotNull('start_date')->orWhereNotNull('end_date');
                 })->get();
    
    return "Current User: {$user->name} (ID: {$user->id})<br>" .
           "Tasks with due dates: {$tasks->count()}<br>" .
           "Projects with dates: {$projects->count()}<br><br>" .
           "Today is: " . now()->format('Y-m-d') . "<br><br>" .
           "Tasks:<br>" . $tasks->pluck('title', 'due_date')->map(function($title, $date) {
               return "$title - Due: $date";
           })->implode('<br>') . "<br><br>" .
           "Projects:<br>" . $projects->map(function($project) {
               return "{$project->name} - Start: " . ($project->start_date ?? 'N/A') . " - End: " . ($project->end_date ?? 'N/A');
           })->implode('<br>');
})->name('calendar-test');

// Calendar route
Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar')->middleware('auth');

// Route to create sample deadlines for testing
Route::post('/create-sample-deadlines', function () {
    if (!auth()->check()) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
    }
    
    $user = auth()->user();
    
    try {
        // Create sample tasks with due dates
        $tasks = [
            [
                'title' => 'Complete Project Report',
                'description' => 'Finish the quarterly project report',
                'due_date' => now()->addDays(1),
                'priority' => 'high',
                'status' => 'to-do',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Team Meeting Preparation',
                'description' => 'Prepare slides for team meeting',
                'due_date' => now()->addDays(3),
                'priority' => 'medium',
                'status' => 'in-progress',
                'user_id' => $user->id,
            ],
            [
                'title' => 'Code Review',
                'description' => 'Review pull requests',
                'due_date' => now()->addDays(5),
                'priority' => 'low',
                'status' => 'to-do',
                'user_id' => $user->id,
            ],
        ];
        
        // Create sample projects with end dates
        $projects = [
            [
                'name' => 'Website Redesign',
                'description' => 'Complete website redesign project',
                'end_date' => now()->addDays(7),
                'priority' => 'high',
                'status' => 'in-progress',
                'user_id' => $user->id,
            ],
            [
                'name' => 'Mobile App Development',
                'description' => 'Develop mobile application',
                'end_date' => now()->addDays(12),
                'priority' => 'medium',
                'status' => 'to-do',
                'user_id' => $user->id,
            ],
        ];
        
        // Insert tasks
        foreach ($tasks as $task) {
            \App\Models\Task::create($task);
        }
        
        // Insert projects
        foreach ($projects as $project) {
            \App\Models\Project::create($project);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Sample deadlines created successfully',
            'tasks_created' => count($tasks),
            'projects_created' => count($projects)
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error creating sample deadlines: ' . $e->getMessage()
        ], 500);
    }
})->name('create-sample-deadlines')->middleware('auth');

// Debug route to check calendar data
Route::get('/debug-calendar-data', function () {
    if (!auth()->check()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    $user = auth()->user();
    
    // Get all tasks for this user
    $allTasks = \App\Models\Task::where('user_id', $user->id)->get();
    $tasksWithDueDates = \App\Models\Task::where('user_id', $user->id)->whereNotNull('due_date')->get();
    
    // Get all projects for this user
    $allProjects = \App\Models\Project::where('user_id', $user->id)->get();
    $projectsWithEndDates = \App\Models\Project::where('user_id', $user->id)->whereNotNull('end_date')->get();
    
    return response()->json([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'total_tasks' => $allTasks->count(),
        'tasks_with_due_dates' => $tasksWithDueDates->count(),
        'total_projects' => $allProjects->count(),
        'projects_with_end_dates' => $projectsWithEndDates->count(),
        'tasks_sample' => $allTasks->take(3)->map(function($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'due_date' => $task->due_date,
                'user_id' => $task->user_id
            ];
        }),
        'projects_sample' => $allProjects->take(3)->map(function($project) {
            return [
                'id' => $project->id,
                'name' => $project->name,
                'end_date' => $project->end_date,
                'user_id' => $project->user_id
            ];
        })
    ]);
})->middleware('auth');

// Comment routes
Route::middleware('auth')->group(function () {
    Route::post('/comments', [App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
    Route::put('/comments/{comment}', [App\Http\Controllers\CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [App\Http\Controllers\CommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('/comments', [App\Http\Controllers\CommentController::class, 'getComments'])->name('comments.get');
});

// Comment debug pages
Route::get('/test-comments-api', function() {
    return view('test-comments-api');
});

Route::get('/debug-reply-test', function() {
    return view('debug-reply-test');
});

// Test route for debugging comments
Route::get('/test-comments', function() {
    $tasks = \App\Models\Task::with('threadedComments')->get();
    $projects = \App\Models\Project::with('threadedComments')->get();
    
    echo "<h2>Debug Comments System</h2>";
    echo "<h3>Tasks with Comments:</h3>";
    foreach ($tasks as $task) {
        echo "<p><strong>Task:</strong> {$task->title} (ID: {$task->id})</p>";
        echo "<p><strong>Comments:</strong> {$task->threadedComments->count()}</p>";
        if ($task->threadedComments->count() > 0) {
            foreach ($task->threadedComments as $comment) {
                echo "<div style='margin-left: 20px;'>- {$comment->content} (depth: {$comment->depth})</div>";
                if ($comment->children && $comment->children->count() > 0) {
                    foreach ($comment->children as $child) {
                        echo "<div style='margin-left: 40px;'>-- {$child->content} (depth: {$child->depth})</div>";
                    }
                }
            }
        }
        echo "<hr>";
    }
    
    echo "<h3>Test Links:</h3>";
    echo "<ul>";
    foreach ($tasks as $task) {
        echo "<li><a href='/tasks/{$task->id}'>Task: {$task->title}</a></li>";
    }
    echo "</ul>";
    
    return "Debug complete";
});

// Test API route for comment functionality
Route::post('/test-comment-api', function(\Illuminate\Http\Request $request) {
    \Log::info('Test comment API called', [
        'authenticated' => auth()->check(),
        'user_id' => auth()->id(),
        'request_data' => $request->all()
    ]);

    if (!auth()->check()) {
        return response()->json([
            'success' => false,
            'message' => 'Not authenticated',
            'debug' => [
                'session_id' => session()->getId(),
                'csrf_token' => csrf_token()
            ]
        ], 401);
    }

    return response()->json([
        'success' => true,
        'message' => 'Authentication and API working',
        'user' => auth()->user()->name,
        'data_received' => $request->all()
    ]);
})->middleware('auth');

// Test route to create a comment
Route::get('/test-create-comment', function() {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $project = \App\Models\Project::first();
    if (!$project) {
        return 'No projects found';
    }
    
    // Test creating a comment
    $comment = \App\Models\Comment::create([
        'content' => 'Test comment from route',
        'user_id' => auth()->id(),
        'commentable_type' => 'App\\Models\\Project',
        'commentable_id' => $project->id,
        'parent_id' => null,
        'depth' => 0,
    ]);
    
    return 'Test comment created with ID: ' . $comment->id;
})->middleware('auth');

// Test page for comment form
Route::get('/comment-test', function() {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('comment-test');
})->middleware('auth');

// Additional navigation routes
Route::get('/tasks', [App\Http\Controllers\TaskController::class, 'index'])->name('tasks.index');
// Backward compatibility alias for old route name
Route::get('/tasks-legacy', [App\Http\Controllers\TaskController::class, 'index'])->name('tasks');

Route::get('/tasks/create', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('add-task');
})->name('tasks.create');

// Add POST route for storing tasks
Route::post('/tasks', [App\Http\Controllers\TaskController::class, 'store'])->name('tasks.store')->middleware('auth');

// Task view and edit routes
Route::get('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'showView'])->name('tasks.show')->middleware('auth');
Route::get('/tasks/{task}/edit', [App\Http\Controllers\TaskController::class, 'edit'])->name('tasks.edit')->middleware('auth');
Route::put('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'updateWeb'])->name('tasks.update')->middleware('auth');
Route::patch('/tasks/{id}/status', [App\Http\Controllers\TaskController::class, 'updateStatus'])->name('tasks.updateStatus')->middleware('auth');

// Task timer controls
Route::post('/tasks/{id}/pause-timer', [App\Http\Controllers\TaskController::class, 'pauseTimer'])->name('tasks.pauseTimer')->middleware('auth');
Route::post('/tasks/{id}/resume-timer', [App\Http\Controllers\TaskController::class, 'resumeTimer'])->name('tasks.resumeTimer')->middleware('auth');

Route::delete('/tasks/{task}', [App\Http\Controllers\TaskController::class, 'destroy'])->name('tasks.destroy')->middleware('auth');

// Info Report Routes - Detailed view of completed tasks and projects
Route::get('/info-report/{type}', function ($type) {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Validate type parameter
    if (!in_array($type, ['tasks', 'projects'])) {
        abort(404);
    }
    
    $user = auth()->user();
    
    try {
        if ($type === 'tasks') {
            // Get completed tasks with related data - include tasks from group projects
            $items = \App\Models\Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('status', 'completed')
                ->with(['project', 'user'])
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {
            // Get completed projects with related data - include group projects where user is a member
            $items = \App\Models\Project::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Projects created by user
                              ->orWhereHas('members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('status', 'completed')
                ->with(['user'])
                ->orderBy('updated_at', 'desc')
                ->get();
        }
        
        return view('info_report', compact('items', 'type', 'user'));
        
    } catch (\Exception $e) {
        \Log::error('Info report error: ' . $e->getMessage());
        
        return view('info_report', [
            'items' => collect([]),
            'type' => $type,
            'user' => $user
        ]);
    }
})->name('info.report')->middleware('auth');

// Individual Item Report Routes - View single task or project
Route::get('/info-report/{type}/{id}', function ($type, $id) {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Validate type parameter
    if (!in_array($type, ['task', 'project'])) {
        abort(404);
    }
    
    $user = auth()->user();
    
    try {
        if ($type === 'task') {
            // Get specific completed task with related data
            // Allow access to tasks created by user OR from projects where user is a member
            $item = \App\Models\Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('id', $id)
                ->where('status', 'completed')
                ->with(['project.members', 'project.files', 'user'])
                ->firstOrFail();
        } else {
            // Get specific completed project with related data
            // Allow access to projects created by user OR where user is a member
            $item = \App\Models\Project::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Projects created by user
                              ->orWhereHas('members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('id', $id)
                ->where('status', 'completed')
                ->with(['user', 'tasks', 'members', 'files'])
                ->firstOrFail();
        }
        
        return view('single_info_report', compact('item', 'type', 'user'));
        
    } catch (\Exception $e) {
        \Log::error('Single item report error: ' . $e->getMessage());
        return redirect()->route('info.report', ['type' => $type . 's'])->with('error', 'Item not found or access denied.');
    }
})->name('single.info.report')->middleware('auth');

// Download Individual Item Report as PDF
Route::post('/info-report/{type}/{id}/download', function ($type, $id) {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Validate type parameter
    if (!in_array($type, ['task', 'project'])) {
        abort(404);
    }
    
    $user = auth()->user();
    
    try {
        if ($type === 'task') {
            // Get specific completed task with related data
            // Allow access to tasks created by user OR from projects where user is a member
            $item = \App\Models\Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('id', $id)
                ->where('status', 'completed')
                ->with(['project.members', 'project.files', 'user'])
                ->firstOrFail();
            
            $filename = 'task_' . $item->id . '_' . str_replace(' ', '_', $item->title) . '_' . now()->format('Y_m_d') . '.pdf';
        } else {
            // Allow access to projects created by user OR where user is a member
            $item = \App\Models\Project::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Projects created by user
                              ->orWhereHas('members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('id', $id)
                ->where('status', 'completed')
                ->with(['user', 'tasks', 'members', 'files'])
                ->firstOrFail();
            
            $filename = 'project_' . $item->id . '_' . str_replace(' ', '_', $item->name) . '_' . now()->format('Y_m_d') . '.pdf';
        }
        
        // Generate PDF using DomPDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.single_item_report', compact('item', 'type', 'user'));
        
        return $pdf->download($filename);
        
    } catch (\Exception $e) {
        \Log::error('Download single item PDF error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to download PDF. Please try again.');
    }
})->name('single.info.report.download')->middleware('auth');

// Download Info Report Route
Route::post('/info-report/{type}/download', function ($type) {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Validate type parameter
    if (!in_array($type, ['tasks', 'projects'])) {
        abort(404);
    }
    
    $user = auth()->user();
    
    try {
        if ($type === 'tasks') {
            // Include tasks created by user OR from projects where user is a member
            $items = \App\Models\Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('status', 'completed')
                ->with(['project', 'user'])
                ->orderBy('updated_at', 'desc')
                ->get();
            
            $filename = 'completed_tasks_report_' . now()->format('Y_m_d_H_i_s') . '.csv';
            $headers = ['ID', 'Title', 'Description', 'Priority', 'Status', 'Project', 'Due Date', 'Completed Date', 'Created Date', 'Created By'];
            
            $callback = function() use ($items, $headers) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $headers);
                
                foreach ($items as $task) {
                    fputcsv($file, [
                        $task->id,
                        $task->title,
                        $task->description ?? '',
                        ucfirst($task->priority ?? 'medium'),
                        ucfirst($task->status),
                        $task->project ? $task->project->name : 'No Project',
                        $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '',
                        $task->updated_at->format('Y-m-d H:i:s'),
                        $task->created_at->format('Y-m-d H:i:s'),
                        $task->user ? $task->user->name : 'Unknown'
                    ]);
                }
                
                fclose($file);
            };
        } else {
            // Include projects created by user OR where user is a member
            $items = \App\Models\Project::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Projects created by user
                              ->orWhereHas('members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                ->where('status', 'completed')
                ->with(['user'])
                ->orderBy('updated_at', 'desc')
                ->get();
            
            $filename = 'completed_projects_report_' . now()->format('Y_m_d_H_i_s') . '.csv';
            $headers = ['ID', 'Name', 'Description', 'Status', 'Start Date', 'End Date', 'Total Tasks', 'Completed Date', 'Created Date', 'Created By'];
            
            $callback = function() use ($items, $headers) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $headers);
                
                foreach ($items as $project) {
                    fputcsv($file, [
                        $project->id,
                        $project->name,
                        $project->description ?? '',
                        ucfirst($project->status),
                        $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '',
                        $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '',
                        $project->tasks()->count(),
                        $project->updated_at->format('Y-m-d H:i:s'),
                        $project->created_at->format('Y-m-d H:i:s'),
                        $project->user ? $project->user->name : 'Unknown'
                    ]);
                }
                
                fclose($file);
            };
        }
        
        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Download report error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to download report. Please try again.');
    }
})->name('info.report.download')->middleware('auth');

// API routes for AJAX - add authentication and web middleware
Route::middleware(['web', 'auth'])->group(function () {
    Route::post('/api/projects', [App\Http\Controllers\ProjectController::class, 'store']);
    Route::get('/api/projects', [App\Http\Controllers\ProjectController::class, 'getProjects']);
    Route::put('/api/projects/{id}', [App\Http\Controllers\ProjectController::class, 'update']);
    Route::delete('/api/projects/{id}', [App\Http\Controllers\ProjectController::class, 'destroy']);
    
    // Task API routes
    Route::post('/api/tasks', [App\Http\Controllers\TaskController::class, 'store']);
    Route::get('/api/tasks', [App\Http\Controllers\TaskController::class, 'getTasks']);
    Route::get('/api/tasks/{id}', [App\Http\Controllers\TaskController::class, 'show']);
    Route::put('/api/tasks/{id}', [App\Http\Controllers\TaskController::class, 'update']);
    Route::delete('/api/tasks/{id}', [App\Http\Controllers\TaskController::class, 'destroy']);
});

// Test route for debugging
Route::get('/test-db', function () {
    try {
        \DB::connection()->getPdo();
        $projects = \App\Models\Project::all();
        return response()->json([
            'database' => 'Connected successfully',
            'projects_count' => $projects->count(),
            'projects' => $projects
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Auth test route
Route::get('/test-auth', function () {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user(),
        'csrf_token' => csrf_token()
    ]);
});

// Direct API test (bypasses authentication for testing)
Route::post('/test-api-direct', function (Request $request) {
    try {
        \Log::info('Direct API test called with data:', $request->all());
        
        // Get first user for testing
        $user = \App\Models\User::first();
        if (!$user) {
            return response()->json(['error' => 'No users found'], 500);
        }
        
        // Manually validate required fields
        if (!$request->has('name') || empty($request->name)) {
            return response()->json(['error' => 'Project name is required'], 422);
        }
        
        if (!$request->has('end_date') || empty($request->end_date)) {
            return response()->json(['error' => 'End date is required'], 422);
        }
        
        // Create project with test user
        $project = \App\Models\Project::create([
            'name' => $request->name,
            'description' => $request->description ?? 'Test description',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => $request->end_date,
            'status' => $request->status ?? 'todo',
            'priority' => $request->priority ?? 'medium',
            'type' => $request->type ?? 'solo',
            'user_id' => $user->id
        ]);
        
        \Log::info('Project created successfully:', ['project_id' => $project->id]);
        
        return response()->json([
            'success' => true,
            'message' => 'Project created successfully',
            'project' => $project
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Direct API test failed:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json([
            'error' => 'Failed to create project: ' . $e->getMessage()
        ], 500);
    }
});

// Direct test page (no auth required)
Route::get('/direct-test', function () {
    return view('direct-test');
});

// Simple test page for project creation
Route::get('/test-project', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    return view('test-project');
});

// Test route for creating project manually
Route::get('/test-create', function () {
    try {
        $user = \App\Models\User::first(); // Get first user for testing
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'No users found']);
        }
        
        $project = \App\Models\Project::create([
            'name' => 'Test Project ' . time(),
            'description' => 'Test description',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addDays(30)->format('Y-m-d'),
            'status' => 'todo',
            'priority' => 'medium',
            'type' => 'solo',
            'user_id' => $user->id
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Project created successfully',
            'project' => $project
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error', 
            'message' => 'Project creation failed: ' . $e->getMessage()
        ]);
    }
});

// Test authentication
Route::get('/test-auth', function () {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user() ? auth()->user()->only(['id', 'name', 'email']) : null
    ]);
});

Route::get('/profile', function () {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    // Get the authenticated user
    $user = auth()->user();
    
    // Pass user data to the profile view
    return view('profile', compact('user'));
})->name('profile');

Route::post('/logout', function () {
    // Log the user out
    auth()->logout();
    
    // Invalidate the session
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    
    // Redirect to login page
    return redirect()->route('login');
})->name('logout');

// Test route to debug file uploads
Route::post('/test-upload-debug', function (\Illuminate\Http\Request $request) {
    \Log::info('Debug upload test started');
    
    return response()->json([
        'has_file' => $request->hasFile('profile_picture'),
        'files' => $_FILES,
        'post_data' => $_POST,
        'request_all' => $request->all(),
        'php_config' => [
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'file_uploads' => ini_get('file_uploads'),
        ],
        'upload_errors' => defined('UPLOAD_ERR_OK') ? 'Upload constants available' : 'Upload constants missing'
    ]);
});

// Profile picture upload route specifically for projects page
Route::post('/projects/upload-profile-picture', function (\Illuminate\Http\Request $request) {
    // Set runtime PHP configuration for file uploads
    ini_set('upload_max_filesize', '5M');
    ini_set('post_max_size', '10M');
    ini_set('memory_limit', '256M');
    ini_set('max_execution_time', 300);
    
    // Make sure user is authenticated
    if (!auth()->check()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    $user = auth()->user();
    
    try {
        // Validate the file
        $request->validate([
            'profile_picture' => 'required|image|max:5120', // 5MB max
        ]);
        
        if ($request->hasFile('profile_picture')) {
            $profilePicture = $request->file('profile_picture');
            
            // Check file size dynamically based on PHP settings
            $maxUploadSize = min(
                return_bytes(ini_get('upload_max_filesize')),
                return_bytes(ini_get('post_max_size')),
                5120 * 1024 // Our application limit of 5MB
            );
            
            if ($profilePicture->getSize() > $maxUploadSize) {
                $maxUploadSizeMB = round($maxUploadSize / 1024 / 1024, 1);
                return response()->json(['error' => "File is too large. Maximum size is {$maxUploadSizeMB}MB."], 422);
            }
            
            // Check file type
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower($profilePicture->getClientOriginalExtension());
            if (!in_array($extension, $allowedTypes)) {
                return response()->json(['error' => 'Invalid file type. Please use JPG, PNG, or GIF.'], 422);
            }
            
            // Create uploads directory if it doesn't exist
            $uploadPath = public_path('uploads/profiles');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                unlink(public_path($user->profile_picture));
            }
            
            // Generate unique filename
            $filename = time() . '_' . $user->id . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $profilePicture->getClientOriginalName());
            
            // Move the file
            if ($profilePicture->move($uploadPath, $filename)) {
                // Update user profile picture in database
                $user->update(['profile_picture' => 'uploads/profiles/' . $filename]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Profile picture updated successfully!',
                    'path' => 'uploads/profiles/' . $filename
                ]);
            } else {
                return response()->json(['error' => 'Failed to save the uploaded file.'], 500);
            }
        }
        
        return response()->json(['error' => 'No file uploaded.'], 422);
        
    } catch (\Exception $e) {
        \Log::error('Profile picture upload error: ' . $e->getMessage());
        return response()->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
    }
});

// Debug route for profile picture upload test
Route::post('/debug-profile-upload', function (\Illuminate\Http\Request $request) {
    try {
        \Log::info('Profile upload debug started');
        \Log::info('Request has file: ' . ($request->hasFile('profile_picture') ? 'yes' : 'no'));
        
        if (!$request->hasFile('profile_picture')) {
            return response()->json(['error' => 'No file uploaded']);
        }
        
        $file = $request->file('profile_picture');
        \Log::info('File details: ' . json_encode([
            'name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime' => $file->getMimeType(),
            'error' => $file->getError()
        ]));
        
        // Simple validation without using return_bytes function
        if ($file->getSize() > 5 * 1024 * 1024) { // 5MB
            return response()->json(['error' => 'File too large']);
        }
        
        if (!in_array($file->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
            return response()->json(['error' => 'Invalid file type']);
        }
        
        // Try to move the file
        $uploadPath = public_path('uploads/profiles');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        $filename = time() . '_debug_' . $file->getClientOriginalName();
        
        if ($file->move($uploadPath, $filename)) {
            return response()->json([
                'success' => true,
                'filename' => $filename,
                'path' => 'uploads/profiles/' . $filename
            ]);
        } else {
            return response()->json(['error' => 'Failed to move file']);
        }
        
    } catch (\Exception $e) {
        \Log::error('Debug upload error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()]);
    }
});

// Temporary auto-login route for testing (remove in production)
Route::get('/test-login', function () {
    $user = \App\Models\User::where('email', 'test@example.com')->first();
    if ($user) {
        auth()->login($user);
        return redirect()->route('profile.edit')->with('success', 'Auto-logged in for testing!');
    } else {
        return redirect()->route('login')->with('error', 'Test user not found');
    }
})->name('test.login');

// Profile Edit Routes
Route::get('/profile/edit', function () {
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    return view('edit-profile');
})->name('profile.edit');

// Helper function to convert PHP size notation to bytes
if (!function_exists('return_bytes')) {
    function return_bytes($val) {
        $val = trim($val);
        $last = strtolower($val[strlen($val)-1]);
        $val = (int)$val;
        switch($last) {
            case 'g':
                $val *= 1024;
            case 'm':
                $val *= 1024;
            case 'k':
                $val *= 1024;
        }
        return $val;
    }
}

Route::put('/profile/update', function (\Illuminate\Http\Request $request) {
    // Set runtime PHP configuration for file uploads
    ini_set('upload_max_filesize', '5M');
    ini_set('post_max_size', '10M');
    ini_set('memory_limit', '256M');
    ini_set('max_execution_time', 300);
    
    // Make sure user is authenticated
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    \Log::info('Profile update started for user: ' . $user->id);
    \Log::info('Has profile picture file: ' . ($request->hasFile('profile_picture') ? 'yes' : 'no'));
    
    // Check if email is being changed and if it's already taken
    if ($request->email !== $user->email) {
        $emailExists = \App\Models\User::where('email', $request->email)
                                     ->where('id', '!=', $user->id)
                                     ->exists();
        if ($emailExists) {
            return redirect()->route('profile.edit')
                           ->withErrors(['email' => 'This email address is already taken by another user.'])
                           ->withInput();
        }
    }
    
    // Calculate max file size based on PHP settings (in KB)
    $maxFileSize = min(
        return_bytes(ini_get('upload_max_filesize')) / 1024,
        return_bytes(ini_get('post_max_size')) / 1024,
        5120 // Our application preference of 5MB
    );
    
    // Validation rules
    $rules = [
        'first_name' => 'nullable|string|max:255',
        'last_name' => 'nullable|string|max:255', 
        'nickname' => 'nullable|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:20',
        'date_of_birth' => 'nullable|date|before:today',
        'profile_picture' => 'nullable|image|max:' . (int)$maxFileSize,
    ];
    
    $validated = $request->validate($rules);
    
    // Handle profile picture upload
    if ($request->hasFile('profile_picture')) {
        \Log::info('Profile picture upload attempt started');
        try {
            $profilePicture = $request->file('profile_picture');
            \Log::info('File received: ' . $profilePicture->getClientOriginalName());
            \Log::info('File size: ' . $profilePicture->getSize() . ' bytes');
            \Log::info('File mime type: ' . $profilePicture->getMimeType());
            
            // Check if file upload had errors
            $uploadError = $profilePicture->getError();
            \Log::info('Upload error code: ' . $uploadError);
            if ($uploadError !== UPLOAD_ERR_OK) {
                $errorMessages = [
                    UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini (currently ' . ini_get('upload_max_filesize') . '). Please choose a file smaller than 5MB.',
                    UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
                    UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                    UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                    UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                    UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                    UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
                ];
                
                $message = $errorMessages[$uploadError] ?? 'Unknown upload error occurred.';
                \Log::error('Upload error: ' . $message);
                return redirect()->route('profile.edit')
                               ->withErrors(['profile_picture' => $message])
                               ->withInput();
            }
            
            // Validate file
            if (!$profilePicture->isValid()) {
                \Log::error('File is not valid');
                return redirect()->route('profile.edit')
                               ->withErrors(['profile_picture' => 'The uploaded file is not valid.'])
                               ->withInput();
            }
            
            // Check file size dynamically based on PHP settings
            $maxUploadSize = min(
                return_bytes(ini_get('upload_max_filesize')),
                return_bytes(ini_get('post_max_size')),
                5120 * 1024 // Our application limit of 5MB
            );
            
            if ($profilePicture->getSize() > $maxUploadSize) {
                $maxUploadSizeMB = round($maxUploadSize / 1024 / 1024, 1);
                \Log::error('File too large: ' . $profilePicture->getSize() . ' bytes, max allowed: ' . $maxUploadSize . ' bytes');
                return redirect()->route('profile.edit')
                               ->withErrors(['profile_picture' => "The profile picture must be less than {$maxUploadSizeMB}MB (current PHP limit: " . ini_get('upload_max_filesize') . ")."])
                               ->withInput();
            }
            
            // Check file type
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower($profilePicture->getClientOriginalExtension());
            \Log::info('File extension: ' . $extension);
            if (!in_array($extension, $allowedTypes)) {
                \Log::error('Invalid file extension: ' . $extension);
                return redirect()->route('profile.edit')
                               ->withErrors(['profile_picture' => 'The profile picture must be a file of type: ' . implode(', ', $allowedTypes) . '.'])
                               ->withInput();
            }
            
            // Create uploads directory if it doesn't exist
            $uploadPath = public_path('uploads/profiles');
            \Log::info('Upload path: ' . $uploadPath);
            if (!file_exists($uploadPath)) {
                \Log::info('Creating upload directory');
                mkdir($uploadPath, 0755, true);
            }
            
            // Delete old profile picture if exists
            if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                \Log::info('Deleting old profile picture: ' . $user->profile_picture);
                unlink(public_path($user->profile_picture));
            }
            
            // Generate unique filename
            $filename = time() . '_' . $user->id . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $profilePicture->getClientOriginalName());
            \Log::info('Generated filename: ' . $filename);
            
            // Move the file
            \Log::info('Attempting to move file to: ' . $uploadPath . '/' . $filename);
            if ($profilePicture->move($uploadPath, $filename)) {
                $validated['profile_picture'] = 'uploads/profiles/' . $filename;
                \Log::info('File uploaded successfully to: ' . $validated['profile_picture']);
            } else {
                \Log::error('Failed to move uploaded file');
                return redirect()->route('profile.edit')
                               ->withErrors(['profile_picture' => 'Failed to save the uploaded file.'])
                               ->withInput();
            }
        } catch (\Exception $e) {
            \Log::error('Profile picture upload exception: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->route('profile.edit')
                           ->withErrors(['profile_picture' => 'The profile picture failed to upload: ' . $e->getMessage()])
                           ->withInput();
        }
    }
    
    // Clean up social links (remove empty values)
    if (isset($validated['social_links'])) {
        $validated['social_links'] = array_filter($validated['social_links']);
        if (empty($validated['social_links'])) {
            $validated['social_links'] = null;
        }
    }
    
    // Generate full name from first and last name (no nickname)
    $fullName = '';
    if ($validated['first_name']) {
        $fullName .= trim($validated['first_name']);
    }
    if ($validated['last_name']) {
        $fullName .= ($fullName ? ' ' : '') . trim($validated['last_name']);
    }
    
    // If we have a full name, update it, otherwise keep existing
    if ($fullName) {
        $validated['name'] = $fullName;
    }
    
    // Set the profile updated timestamp
    $validated['profile_updated_at'] = now();
    
    // Update the user
    $user->update($validated);
    
    // Redirect back with success message
    return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    
})->name('profile.update');

// Project creation route (like profile update)
Route::post('/projects/create', function (\Illuminate\Http\Request $request) {
    // Check authentication
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $user = auth()->user();
    \Log::info('Project creation started for user: ' . $user->id);
    
    try {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_type' => 'required|in:solo,group',
            'project_status' => 'required|in:todo,in-progress,completed',
            'project_priority' => 'required|in:low,medium,high',
            'end_date' => 'required|string', // Changed to string to accept datetime format
            // Files
            'project_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            // Tasks
            'tasks.*.title' => 'nullable|string|max:255',
            'tasks.*.due_date' => 'nullable|string', // Changed to handle datetime format
            'tasks.*.assigned_to' => 'nullable|string|max:255',
            // Members (for group projects)
            'member_name.*' => 'nullable|string|max:255',
            'member_email.*' => 'nullable|email',
            'member_role.*' => 'nullable|string|max:255',
        ]);
        
        \Log::info('Project validation passed:', $validated);
        
        // Parse the end_date with time
        $endDateTime = null;
        if (!empty($validated['end_date'])) {
            try {
                // Try to parse as datetime first (YYYY-MM-DD HH:MM format)
                $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $validated['end_date'], 'Asia/Dhaka');
            } catch (\Exception $e) {
                // Fallback to date only if datetime parsing fails
                $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d', $validated['end_date'], 'Asia/Dhaka')->endOfDay();
            }
        }
        
        // Create the project
        $project = \App\Models\Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => now('Asia/Dhaka')->format('Y-m-d'),
            'end_date' => $endDateTime,
            'status' => $validated['project_status'],
            'priority' => $validated['project_priority'],
            'type' => $validated['project_type'],
            'user_id' => $user->id,
        ]);
        
        \Log::info('Project created successfully:', ['project_id' => $project->id]);
        
        // Handle file uploads
        if ($request->hasFile('project_files')) {
            foreach ($request->file('project_files') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('project_files', $fileName, 'public');
                
                // You can save file info to database if needed
                \Log::info('File uploaded:', ['project_id' => $project->id, 'file' => $fileName]);
            }
        }
        
        // Create tasks if provided
        if (isset($validated['tasks'])) {
            foreach ($validated['tasks'] as $taskData) {
                if (!empty($taskData['title'])) {
                    $createTaskData = [
                        'project_id' => $project->id,
                        'title' => $taskData['title'],
                        'description' => $taskData['description'] ?? '',
                        'status' => $taskData['status'] ?? 'todo',
                        'priority' => $taskData['priority'] ?? 'medium',
                        'user_id' => $user->id,
                    ];
                    
                    // Parse due_date with time if provided
                    if (!empty($taskData['due_date'])) {
                        try {
                            // Try to parse as datetime first (YYYY-MM-DD HH:MM format)
                            $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $taskData['due_date'], 'Asia/Dhaka');
                            $createTaskData['due_date'] = $dueDatetime;
                        } catch (\Exception $e) {
                            // Fallback to date only if datetime parsing fails
                            try {
                                $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d', $taskData['due_date'], 'Asia/Dhaka')->endOfDay();
                                $createTaskData['due_date'] = $dueDatetime;
                            } catch (\Exception $e2) {
                                // If both fail, log error and skip due_date
                                \Log::error('Failed to parse task due_date:', ['due_date' => $taskData['due_date']]);
                            }
                        }
                    }
                    
                    if (!empty($taskData['assigned_to'])) {
                        $createTaskData['assigned_to'] = $taskData['assigned_to'];
                    }
                    
                    $task = \App\Models\Task::create($createTaskData);
                    \Log::info('Task created:', ['task_id' => $task->id]);
                }
            }
        }
        
        // Create project members if it's a group project
        if ($validated['project_type'] === 'group' && isset($validated['member_name'])) {
            foreach ($validated['member_name'] as $index => $memberName) {
                if (!empty($memberName) && !empty($validated['member_email'][$index])) {
                    $member = \App\Models\ProjectMember::create([
                        'project_id' => $project->id,
                        'name' => $memberName,
                        'email' => $validated['member_email'][$index],
                        'role' => $validated['member_role'][$index] ?? 'Member',
                    ]);
                    \Log::info('Project member created:', ['member_id' => $member->id]);
                }
            }
        }
        
        \Log::info('Project creation completed successfully');
        
        // Redirect to projects page with success message
        return redirect()->route('projects')->with('success', 'Project created successfully!');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        \Log::error('Project validation failed:', $e->errors());
        return redirect()->back()
                         ->withErrors($e->errors())
                         ->withInput();
    } catch (\Exception $e) {
        \Log::error('Project creation failed:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return redirect()->back()
                         ->withErrors(['error' => 'Failed to create project: ' . $e->getMessage()])
                         ->withInput();
    }
})->name('projects.create');

// Password Reset Routes
Route::get('/forgot-password', function () {
    return view('forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (\Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);
    
    // Check if user exists
    $user = \App\Models\User::where('email', $request->email)->first();
    
    if (!$user) {
        return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
    }
    
    // Generate a password reset token
    $token = \Illuminate\Support\Str::random(64);
    
    // Store the token in the database (you would typically use a password_resets table)
    // For simplicity, we'll store it in the user's remember_token field temporarily
    $user->update(['remember_token' => $token]);
    
    // In a real application, you would send an email here
    // For demo purposes, we'll just redirect with a success message
    return back()->with('status', 'We have emailed your password reset link! For demo purposes, check your terminal/logs for the reset link.');
    
})->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    // Find user by token
    $user = \App\Models\User::where('remember_token', $token)->first();
    
    if (!$user) {
        return redirect()->route('password.request')
            ->withErrors(['email' => 'This password reset token is invalid.']);
    }
    
    return view('reset-password', [
        'token' => $token,
        'email' => $user->email
    ]);
})->name('password.reset');

Route::post('/reset-password', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);
    
    // Find user by token and email
    $user = \App\Models\User::where('email', $request->email)
                           ->where('remember_token', $request->token)
                           ->first();
    
    if (!$user) {
        return back()->withErrors(['email' => 'This password reset token is invalid.']);
    }
    
    // Update the user's password
    $user->update([
        'password' => bcrypt($request->password),
        'remember_token' => null, // Clear the reset token
    ]);
    
    // Log the user in
    auth()->login($user);
    
    // Redirect to dashboard with success message
    return redirect()->route('dashboard')->with('status', 'Your password has been reset successfully!');
    
})->name('password.update');

// Update project status
Route::patch('/projects/{project}/status', function (\Illuminate\Http\Request $request, \App\Models\Project $project) {
    // Ensure user owns the project
    if ($project->user_id !== auth()->id()) {
        return response()->json(['error' => 'Unauthorized'], 403);
    }
    
    $validated = $request->validate([
        'status' => 'required|in:todo,in-progress,completed'
    ]);
    
    $project->update(['status' => $validated['status']]);
    
    return response()->json([
        'success' => true,
        'message' => 'Project status updated successfully',
        'project' => $project
    ]);
})->middleware('auth');

// File download route
Route::get('/file/download/{id}', function ($id) {
    \Log::info('File download route hit with ID: ' . $id);
    
    $file = \App\Models\ProjectFile::find($id);
    
    if (!$file) {
        \Log::error('File not found with ID: ' . $id);
        abort(404, 'File not found');
    }
    
    \Log::info('File found: ' . $file->original_name);
    
    // Check if user has access to this file (through project membership)
    $user = auth()->user();
    if (!$user) {
        \Log::error('User not authenticated');
        abort(403, 'Unauthorized');
    }
    
    $project = $file->project;
    if (!$project) {
        \Log::error('Project not found for file ID: ' . $id);
        abort(404, 'Project not found');
    }
    
    // Check if user has access to this project
    $hasAccess = $project->user_id === $user->id || 
                 $project->members()->where('user_id', $user->id)->exists();
    
    if (!$hasAccess) {
        \Log::error('User does not have access to project ID: ' . $project->id);
        abort(403, 'Unauthorized access to file');
    }
    
    $filePath = storage_path('app/public/' . $file->file_path);
    
    \Log::info('Attempting to download file from: ' . $filePath);
    
    if (!file_exists($filePath)) {
        \Log::error('File not found on disk: ' . $filePath);
        abort(404, 'File not found on disk');
    }
    
    return response()->download($filePath, $file->original_name);
})->middleware('auth')->name('file.download');

// Task attachment download route
Route::get('/task/{taskId}/attachment/{filename}', function ($taskId, $filename) {
    $task = \App\Models\Task::find($taskId);
    
    if (!$task) {
        abort(404, 'Task not found');
    }
    
    // Check if user has access to this task (through project membership or ownership)
    $user = auth()->user();
    if (!$user) {
        abort(403, 'Unauthorized');
    }
    
    $project = $task->project;
    if (!$project) {
        abort(404, 'Project not found');
    }
    
    // Check if user has access to this project
    $hasAccess = $project->user_id === $user->id || 
                 $project->members()->where('user_id', $user->id)->exists();
    
    if (!$hasAccess) {
        abort(403, 'Unauthorized access to task attachment');
    }
    
    // Check if the filename is in the task's attachments array
    if (!in_array($filename, $task->attachments ?? [])) {
        abort(404, 'Attachment not found in task');
    }
    
    // Construct the file path (assuming attachments are stored in task-attachments folder in public storage)
    $filePath = storage_path('app/public/task-attachments/' . $filename);
    
    if (!file_exists($filePath)) {
        abort(404, 'Attachment file not found on disk');
    }
    
    return response()->download($filePath, $filename);
})->middleware('auth')->name('task.attachment.download');

// API Routes for Dynamic Updates
Route::middleware('auth')->group(function () {
    // Dashboard API routes
    Route::get('/api/dashboard/stats', [App\Http\Controllers\DashboardController::class, 'getStats'])->name('api.dashboard.stats');
    
    // Reports API routes
    Route::get('/api/reports/data', [App\Http\Controllers\ReportController::class, 'getData'])->name('api.reports.data');
    Route::post('/api/tasks/{task}/complete', [App\Http\Controllers\ReportController::class, 'completeTask'])->name('api.tasks.complete');
    Route::post('/api/reports/export', [App\Http\Controllers\ReportController::class, 'export'])->name('api.reports.export');
    
    // Task management API routes (for real-time updates)
    Route::get('/api/tasks', [App\Http\Controllers\TaskController::class, 'getTasksApi'])->name('api.tasks.get');
    Route::post('/api/tasks/{task}/status', [App\Http\Controllers\TaskController::class, 'updateStatusApi'])->name('api.tasks.updateStatus');
    
    // Project management API routes (for real-time updates)
    Route::get('/api/projects', [App\Http\Controllers\ProjectController::class, 'getProjectsApi'])->name('api.projects.get');
    Route::post('/api/projects/{project}/status', [App\Http\Controllers\ProjectController::class, 'updateStatusApi'])->name('api.projects.updateStatus');
});

// Temporary debug route for checking task times
Route::get('/debug-task-time/{id}', function($id) {
    $task = \App\Models\Task::findOrFail($id);
    
    return [
        'task_id' => $task->id,
        'title' => $task->title,
        'due_date_raw' => $task->getRawOriginal('due_date'),
        'due_date_carbon' => $task->due_date ? $task->due_date->toDateTimeString() : null,
        'due_date_formatted' => $task->due_date ? $task->due_date->format('M j, Y \a\t g:i A') : null,
        'due_date_24h' => $task->due_date ? $task->due_date->format('Y-m-d H:i:s') : null,
        'timezone' => $task->due_date ? $task->due_date->timezoneName : null,
        'updated_at' => $task->updated_at->toDateTimeString(),
    ];
})->name('debug.task.time');