<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use App\Models\ProjectMember;
use App\Models\ProjectFile;
use Illuminate\Support\Facades\Log;

class ProjectController extends Controller
{
    /**
     * Display the projects page
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $user = auth()->user();
        
        // Get projects owned by the user OR where the user is a member
        $projects = Project::where(function($query) use ($user) {
            $query->where('user_id', $user->id) // Projects owned by user
                  ->orWhereHas('members', function($memberQuery) use ($user) {
                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                  ->orWhere('email', $user->email); // Fallback: check by email
                  });
        })->with(['tasks', 'members', 'user'])->get();
        
        // Debug: Log the project count
        \Log::info('Projects page loaded', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'projects_count' => $projects->count(),
            'projects' => $projects->pluck('name')->toArray()
        ]);
        
        // Ensure projects is always a collection
        if (!$projects) {
            $projects = collect();
        }
        
        return view('project', compact('user', 'projects'));
    }
    
    /**
     * Store a new project
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Log the incoming request data
        \Log::info('Project creation request:', [
            'user_id' => auth()->id(),
            'data' => $request->all()
        ]);

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'end_time' => 'nullable|string', // Add end_time validation
                'status' => 'required|in:todo,in-progress,completed',
                'priority' => 'required|in:low,medium,high',
                'type' => 'required|in:solo,group',
                'owner_role' => 'nullable|string|max:255', // For group projects, owner's role
                'tasks' => 'nullable|array',
                'tasks.*.title' => 'string|max:255',
                'tasks.*.description' => 'nullable|string',
                'tasks.*.due_date' => 'nullable|date',
                'tasks.*.assigned_to' => 'nullable|string',
                'tasks.*.priority' => 'nullable|in:low,medium,high',
                'tasks.*.status' => 'nullable|in:todo,in-progress,completed',
                'members' => 'nullable|array',
                'members.*.name' => 'string|max:255',
                'members.*.email' => 'email',
                'members.*.role' => 'nullable|string|max:255',
                'project_files.*' => 'nullable|file|max:5120|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif,zip,rar',
            ]);

            \Log::info('Validation passed:', $validated);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed:', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'error' => 'Validation failed',
                'message' => 'Please check all required fields',
                'errors' => $e->errors()
            ], 422);
        }

        try {
            // Handle start_date - set to beginning of day
            $startDateTime = null;
            if (isset($validated['start_date']) && !empty($validated['start_date'])) {
                try {
                    $startDateTime = \Carbon\Carbon::parse($validated['start_date'], 'Asia/Dhaka')->startOfDay();
                } catch (\Exception $e) {
                    \Log::error('Start date parsing failed:', ['date' => $validated['start_date'], 'error' => $e->getMessage()]);
                    throw new \Exception('Invalid start date format');
                }
            }

            // Handle end_date and end_time combination
            $endDateTime = null;
            if (isset($validated['end_date']) && !empty($validated['end_date'])) {
                try {
                    if (isset($validated['end_time']) && !empty($validated['end_time'])) {
                        // Combine date and time
                        $dateTimeString = $validated['end_date'] . ' ' . $validated['end_time'];
                        $endDateTime = \Carbon\Carbon::parse($dateTimeString, 'Asia/Dhaka');
                    } else {
                        // If only date is provided, set to end of day
                        $endDateTime = \Carbon\Carbon::parse($validated['end_date'], 'Asia/Dhaka')->endOfDay();
                    }
                } catch (\Exception $e) {
                    \Log::error('End date parsing failed:', [
                        'date' => $validated['end_date'], 
                        'time' => $validated['end_time'] ?? 'none',
                        'error' => $e->getMessage()
                    ]);
                    // Fallback to just the date
                    try {
                        $endDateTime = \Carbon\Carbon::parse($validated['end_date'], 'Asia/Dhaka')->endOfDay();
                    } catch (\Exception $e2) {
                        throw new \Exception('Invalid end date format');
                    }
                }
            }

            // Create project
            $project = Project::create([
                'name' => trim($validated['name']),
                'description' => $validated['description'] ? trim($validated['description']) : null,
                'start_date' => $startDateTime,
                'end_date' => $endDateTime,
                'status' => $validated['status'],
                'priority' => $validated['priority'],
                'type' => $validated['type'],
                'user_id' => auth()->id(),
            ]);

            \Log::info('Project created successfully:', [
                'project_id' => $project->id,
                'name' => $project->name,
                'user_id' => auth()->id()
            ]);

            // Create tasks if provided
            if (isset($validated['tasks']) && is_array($validated['tasks'])) {
                foreach ($validated['tasks'] as $taskData) {
                    if (!empty($taskData['title'])) {
                        try {
                            // Handle task due date
                            $taskDueDate = null;
                            if (isset($taskData['due_date']) && !empty($taskData['due_date'])) {
                                try {
                                    $taskDueDate = \Carbon\Carbon::parse($taskData['due_date'], 'Asia/Dhaka');
                                } catch (\Exception $e) {
                                    \Log::warning('Task due date parsing failed:', [
                                        'due_date' => $taskData['due_date'],
                                        'error' => $e->getMessage()
                                    ]);
                                    $taskDueDate = null; // Set to null if parsing fails
                                }
                            }

                            // Resolve task assignment if needed
                            $assignedTo = $taskData['assigned_to'] ?? null;
                            if (!empty($assignedTo)) {
                                $assignedTo = $this->resolveProjectTaskAssignment($assignedTo, $project->id);
                            }

                            $task = Task::create([
                                'project_id' => $project->id,
                                'title' => $taskData['title'],
                                'description' => $taskData['description'] ?? null,
                                'due_date' => $taskDueDate,
                                'assigned_to' => $assignedTo,
                                'priority' => $taskData['priority'] ?? 'medium',
                                'status' => $taskData['status'] ?? 'todo',
                                'user_id' => auth()->id(),
                            ]);
                            \Log::info('Task created:', ['task_id' => $task->id]);
                        } catch (\Exception $e) {
                            \Log::error('Task creation failed:', [
                                'task_data' => $taskData,
                                'error' => $e->getMessage()
                            ]);
                            // Continue with other tasks even if one fails
                        }
                    }
                }
            }

            // For group projects, add the project owner as a member with their selected role
            if ($validated['type'] === 'group') {
                $ownerRole = $validated['owner_role'] ?? 'Team Leader';
                $ownerUser = auth()->user();
                
                ProjectMember::create([
                    'project_id' => $project->id,
                    'name' => $ownerUser->name,
                    'email' => $ownerUser->email,
                    'role' => $ownerRole,
                    'user_id' => $ownerUser->id, // Link to the actual user
                ]);
                
                \Log::info('Project owner added as member:', [
                    'project_id' => $project->id,
                    'user_id' => $ownerUser->id,
                    'role' => $ownerRole
                ]);
            }

            // Create project members if provided (for group projects)
            if (isset($validated['members']) && is_array($validated['members'])) {
                foreach ($validated['members'] as $memberData) {
                    if (!empty($memberData['name']) && !empty($memberData['email'])) {
                        // Check if a user with this email already exists
                        $existingUser = \App\Models\User::where('email', $memberData['email'])->first();
                        
                        $member = ProjectMember::create([
                            'project_id' => $project->id,
                            'user_id' => $existingUser ? $existingUser->id : null, // Link to existing user if found
                            'name' => $memberData['name'],
                            'email' => $memberData['email'],
                            'role' => $memberData['role'] ?? 'Member',
                        ]);
                        
                        \Log::info('Project member created:', [
                            'member_id' => $member->id,
                            'linked_to_user' => $existingUser ? $existingUser->id : 'no',
                            'user_email' => $memberData['email']
                        ]);
                    }
                }
            }

            // Handle file uploads if provided
            if ($request->hasFile('project_files')) {
                foreach ($request->file('project_files') as $file) {
                    try {
                        // Generate unique filename
                        $fileName = time() . '_' . $file->getClientOriginalName();
                        
                        // Store file in public storage
                        $filePath = $file->storeAs('project_files/' . $project->id, $fileName, 'public');
                        
                        // Store file information in database
                        ProjectFile::create([
                            'project_id' => $project->id,
                            'original_name' => $file->getClientOriginalName(),
                            'file_name' => $fileName,
                            'file_path' => $filePath,
                            'file_type' => $file->getClientOriginalExtension(),
                            'file_size' => $file->getSize(),
                        ]);
                        
                        \Log::info('File uploaded:', [
                            'project_id' => $project->id,
                            'original_name' => $file->getClientOriginalName(),
                            'file_path' => $filePath
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('File upload failed:', [
                            'project_id' => $project->id,
                            'file_name' => $file->getClientOriginalName(),
                            'error' => $e->getMessage()
                        ]);
                        // Continue with other files even if one fails
                    }
                }
            }

            \Log::info('Project and tasks created successfully');

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully',
                'project' => $project->load(['tasks', 'members', 'files'])
            ]);

        } catch (\Carbon\Exceptions\InvalidFormatException $e) {
            \Log::error('Date format error during project creation:', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'error' => 'Date format error',
                'message' => 'Please check the date and time formats provided.'
            ], 400);
            
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Database query error during project creation:', [
                'error' => $e->getMessage(),
                'sql' => $e->getSql(),
                'bindings' => $e->getBindings()
            ]);
            
            return response()->json([
                'error' => 'Database error',
                'message' => 'Failed to save project to database. Please try again.'
            ], 500);
            
        } catch (\Exception $e) {
            \Log::error('General error during project creation:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'error' => 'Server error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get projects as JSON for AJAX
     */
    public function getProjects()
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $projects = Project::where('user_id', auth()->id())
            ->with(['tasks', 'members'])
            ->get();
            
        return response()->json($projects);
    }

    /**
     * Update a project
     */
    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        $project = Project::with('members')->find($id);

        if (!$project) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Project not found'], 404);
            }
            abort(404, 'Project not found');
        }

        // Check if user has permission to edit this project
        if (!$this->userCanEditProject($project)) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized. Only Team Leaders can edit projects.'], 403);
            }
            abort(403, 'Unauthorized access to this project. Only Team Leaders can edit projects.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date', // Made optional since we override it
            'end_date' => 'required|date',
            'end_time' => 'nullable|string', // Add end_time validation
            'status' => 'required|in:todo,in-progress,completed',
            'priority' => 'required|in:low,medium,high',
            'type' => 'required|in:solo,group',
            'files.*' => 'nullable|file|max:10240', // 10MB max per file
            'delete_files' => 'nullable|array',
            'delete_files.*' => 'integer',
            'members' => 'nullable|array',
            'members.*.name' => 'required_with:members|string|max:255',
            'members.*.email' => 'required_with:members|email|max:255',
            'members.*.role' => 'required_with:members|string|in:Team Member,Team Leader,member,lead,Member,Leader',
            // Task validation
            'existing_tasks' => 'nullable|array',
            'existing_tasks.*.title' => 'required|string|max:255',
            'existing_tasks.*.description' => 'nullable|string',
            'existing_tasks.*.due_date' => 'nullable|date',
            'existing_tasks.*.due_time' => 'nullable|string',
            'existing_tasks.*.assigned_to' => 'nullable|string|max:255',
            'existing_tasks.*.priority' => 'required|in:low,medium,high',
            'existing_tasks.*.status' => 'required|in:todo,in-progress,completed',
            'new_tasks' => 'nullable|array',
            'new_tasks.*.title' => 'required|string|max:255',
            'new_tasks.*.description' => 'nullable|string',
            'new_tasks.*.due_date' => 'nullable|date',
            'new_tasks.*.due_time' => 'nullable|string',
            'new_tasks.*.assigned_to' => 'nullable|string|max:255',
            'new_tasks.*.priority' => 'required|in:low,medium,high',
            'new_tasks.*.status' => 'required|in:todo,in-progress,completed',
            'deleted_tasks' => 'nullable|array',
            'deleted_tasks.*' => 'integer',
        ]);

        // Handle start_date and start_time combination
        $startDateTime = $project->created_at; // Always use creation date for start_date

        // Handle end_date and end_time combination
        $endDateTime = null;
        if (isset($validated['end_date']) && !empty($validated['end_date'])) {
            if (isset($validated['end_time']) && !empty($validated['end_time'])) {
                // Combine date and time
                try {
                    $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                        $validated['end_date'] . ' ' . $validated['end_time'], 'Asia/Dhaka');
                } catch (\Exception $e) {
                    // If time parsing fails, use end of day for the date
                    $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d', 
                        $validated['end_date'], 'Asia/Dhaka')->endOfDay();
                }
            } else {
                // If only date is provided, set to end of day
                $endDateTime = \Carbon\Carbon::createFromFormat('Y-m-d', 
                    $validated['end_date'], 'Asia/Dhaka')->endOfDay();
            }
        }

        // Update basic project information
        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'start_date' => $startDateTime,
            'end_date' => $endDateTime,
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'type' => $validated['type'],
        ]);

        // Handle file deletions if any
        if ($request->has('delete_files')) {
            foreach ($request->delete_files as $fileId) {
                $file = ProjectFile::where('id', $fileId)
                    ->where('project_id', $project->id)
                    ->first();
                
                if ($file) {
                    // Delete physical file
                    \Storage::disk('public')->delete($file->file_path);
                    // Delete database record
                    $file->delete();
                }
            }
        }

        // Handle file uploads if any
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $fileName = time() . '_' . $originalName;
                $filePath = $file->storeAs('project_files/' . $project->id, $fileName, 'public');
                
                // Store file information in database
                ProjectFile::create([
                    'project_id' => $project->id,
                    'original_name' => $originalName,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        // Handle team members if group project
        if ($validated['type'] === 'group' && isset($validated['members'])) {
            // Clear existing members (you might want to implement a more sophisticated update logic)
            ProjectMember::where('project_id', $project->id)->delete();
            
            // Add new members
            foreach ($validated['members'] as $memberData) {
                // Check if a user with this email already exists
                $existingUser = \App\Models\User::where('email', $memberData['email'])->first();
                
                ProjectMember::create([
                    'project_id' => $project->id,
                    'user_id' => $existingUser ? $existingUser->id : null, // Link to existing user if found
                    'name' => $memberData['name'],
                    'email' => $memberData['email'],
                    'role' => $memberData['role'],
                ]);
                
                \Log::info('Project member updated/created:', [
                    'project_id' => $project->id,
                    'linked_to_user' => $existingUser ? $existingUser->id : 'no',
                    'user_email' => $memberData['email']
                ]);
            }
        } elseif ($validated['type'] === 'solo') {
            // Remove all members if changed to solo project
            ProjectMember::where('project_id', $project->id)->delete();
        }

        // Handle task management
        
        // 1. Delete tasks marked for deletion
        if (isset($validated['deleted_tasks']) && is_array($validated['deleted_tasks'])) {
            Task::where('project_id', $project->id)
                ->whereIn('id', $validated['deleted_tasks'])
                ->where('user_id', auth()->id())
                ->delete();
        }

        // 2. Update existing tasks
        if (isset($validated['existing_tasks']) && is_array($validated['existing_tasks'])) {
            foreach ($validated['existing_tasks'] as $taskId => $taskData) {
                $task = Task::where('id', $taskId)
                    ->where('project_id', $project->id)
                    ->where('user_id', auth()->id())
                    ->first();
                
                if ($task) {
                    // Handle due_date and due_time combination
                    $dueDate = null;
                    if (isset($taskData['due_date']) && !empty($taskData['due_date'])) {
                        if (isset($taskData['due_time']) && !empty($taskData['due_time'])) {
                            // Combine date and time
                            try {
                                $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                                    $taskData['due_date'] . ' ' . $taskData['due_time'], 'Asia/Dhaka');
                            } catch (\Exception $e) {
                                // If time parsing fails, use end of day for the date
                                $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d', 
                                    $taskData['due_date'], 'Asia/Dhaka')->endOfDay();
                            }
                        } else {
                            // If only date is provided, set to end of day
                            $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d', 
                                $taskData['due_date'], 'Asia/Dhaka')->endOfDay();
                        }
                    }
                        
                    $task->update([
                        'title' => $taskData['title'],
                        'description' => $taskData['description'] ?? null,
                        'due_date' => $dueDate,
                        'assigned_to' => $taskData['assigned_to'] ?? null,
                        'priority' => $taskData['priority'],
                        'status' => $taskData['status'],
                    ]);
                }
            }
        }

        // 3. Create new tasks
        if (isset($validated['new_tasks']) && is_array($validated['new_tasks'])) {
            foreach ($validated['new_tasks'] as $taskData) {
                if (!empty($taskData['title'])) {
                    // Handle due_date and due_time combination
                    $dueDate = null;
                    if (isset($taskData['due_date']) && !empty($taskData['due_date'])) {
                        if (isset($taskData['due_time']) && !empty($taskData['due_time'])) {
                            // Combine date and time
                            try {
                                $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                                    $taskData['due_date'] . ' ' . $taskData['due_time'], 'Asia/Dhaka');
                            } catch (\Exception $e) {
                                // If time parsing fails, use end of day for the date
                                $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d', 
                                    $taskData['due_date'], 'Asia/Dhaka')->endOfDay();
                            }
                        } else {
                            // If only date is provided, set to end of day
                            $dueDate = \Carbon\Carbon::createFromFormat('Y-m-d', 
                                $taskData['due_date'], 'Asia/Dhaka')->endOfDay();
                        }
                    }
                        
                    Task::create([
                        'project_id' => $project->id,
                        'title' => $taskData['title'],
                        'description' => $taskData['description'] ?? null,
                        'due_date' => $dueDate,
                        'assigned_to' => $taskData['assigned_to'] ?? null,
                        'priority' => $taskData['priority'],
                        'status' => $taskData['status'],
                        'user_id' => auth()->id(),
                    ]);
                }
            }
        }

        // Handle API requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project updated successfully',
                'project' => $project
            ]);
        }

        // Handle form requests - redirect to projects index to see updated list
        return redirect()->route('projects')
            ->with('success', 'Project updated successfully! All changes have been saved.');
    }

    /**
     * Delete a project
     */
    public function destroy(Project $project)
    {
        if (!auth()->check()) {
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            return redirect()->route('login');
        }

        // Check if the user can delete this project (owner or Team Leader)
        if (!$this->userCanEditProject($project)) {
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Unauthorized. Only project owners and Team Leaders can delete projects.'], 403);
            }
            abort(403, 'Unauthorized access to this project. Only project owners and Team Leaders can delete projects.');
        }

        // Delete associated tasks first
        $project->tasks()->delete();
        
        // Delete associated files
        $project->files()->delete();
        
        // Delete associated members
        $project->members()->delete();
        
        // Delete the project
        $project->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully'
            ]);
        }

        // For web requests, redirect to projects page with success message
        return redirect()->route('projects')->with('success', 'Project deleted successfully!');
    }
    
    /**
     * Show a specific project (View functionality)
     */
    public function show(Project $project)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Check if the user can view this project (owner or team member)
        if (!$this->userCanViewProject($project)) {
            abort(403, 'Unauthorized access to this project.');
        }
        
        // Load project with related files, members, and threaded comments
        $project->load(['files', 'members', 'threadedComments', 'tasks']);
        
        // Get current user for filtering personal tasks
        $user = auth()->user();
        
        // Determine current user's role in the project
        $currentUserRole = null;
        $currentUserId = auth()->id();
        $currentUserEmail = auth()->user()->email;
        
        if ($project->type === 'group') {
            // Check in the project members relationship
            foreach ($project->members as $member) {
                // Check by email first (most reliable)
                if ($member->email === $currentUserEmail) {
                    $currentUserRole = $member->role ?? 'Team Member';
                    break;
                }
                // Fallback: check by user ID if available
                if ($member->user_id && $member->user_id == $currentUserId) {
                    $currentUserRole = $member->role ?? 'Team Member';
                    break;
                }
            }
            
            // Fallback: if user is project owner but not found in members
            if (!$currentUserRole && $project->user_id === $currentUserId) {
                $currentUserRole = 'Project Registrar';
            }
        } else {
            // For solo projects, the owner is the project owner
            $currentUserRole = 'Project Owner';
        }
        
        // Get current user's specifically assigned tasks for the "My Tasks" section
        $myTasks = collect();
        if ($project->type === 'group') {
            // Filter project tasks to only show tasks assigned to the current user
            $myTasks = $project->tasks->filter(function($task) use ($user) {
                // Check multiple assignment patterns
                $assignedTo = $task->assigned_to;
                
                if (!$assignedTo) {
                    return false;
                }
                
                // Direct matches
                if ($assignedTo === $user->name || 
                    $assignedTo === $user->email ||
                    $assignedTo === (string)$user->id ||
                    $assignedTo === 'You (Task Registrar)') {
                    return true;
                }
                
                // Handle potential nickname format in old assignments
                // Check if assigned_to contains the user's name without nickname
                if ($user->first_name && $user->last_name) {
                    $nameWithoutNickname = $user->first_name . ' ' . $user->last_name;
                    if ($assignedTo === $nameWithoutNickname) {
                        return true;
                    }
                    
                    // Check if assigned_to starts with the user's name and has nickname in parentheses
                    if (str_starts_with($assignedTo, $nameWithoutNickname . ' (')) {
                        return true;
                    }
                }
                
                // Fallback: check if the assigned name (removing any nickname) matches the user's current name
                $cleanAssignedName = preg_replace('/\s*\([^)]*\)$/', '', $assignedTo);
                if ($cleanAssignedName === $user->name) {
                    return true;
                }
                
                return false;
            });
        }
        
        return view('projects.show', compact('project', 'currentUserRole', 'myTasks'));
    }
    
    /**
     * Show the edit form for a specific project
     */
    public function edit(Project $project)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Check if user has permission to edit this project
        if (!$this->userCanEditProject($project)) {
            abort(403, 'Unauthorized access to this project. Only Team Leaders can edit projects.');
        }
        
        // Load project with related files, members, and tasks
        $project->load(['files', 'members', 'tasks']);
        
        // Determine current user's role
        $currentUserRole = null;
        $currentUserId = auth()->id();
        $currentUserEmail = auth()->user()->email;
        
        if ($project->type === 'group') {
            foreach ($project->members as $member) {
                if ($member->email === $currentUserEmail || ($member->user_id && $member->user_id == $currentUserId)) {
                    $currentUserRole = $member->role ?? 'Team Member';
                    break;
                }
            }
            
            // Fallback: if user is project owner but not found in members
            if (!$currentUserRole && $project->user_id === $currentUserId) {
                $currentUserRole = 'Project Owner';
            }
        } else {
            $currentUserRole = 'Project Owner';
        }
        
        return view('projects.edit', compact('project', 'currentUserRole'));
    }

    /**
     * Check if the current user can edit the project
     * User can edit if:
     * 1. They are the project owner AND their role is Team Leader (for group projects)
     * 2. They are a project member with Team Leader role (for group projects)
     * 3. They are the project owner (for solo projects)
     */
    private function userCanEditProject($project)
    {
        $user = auth()->user();
        
        // For solo projects, only the owner can edit
        if ($project->type === 'solo') {
            return $project->user_id === $user->id;
        }
        
        // For group projects, check if user is a Team Leader
        if ($project->type === 'group') {
            // Check in project members for Team Leader role
            foreach ($project->members as $member) {
                if (($member->email === $user->email || ($member->user_id && $member->user_id == $user->id)) 
                    && $member->role === 'Team Leader') {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Check if the user can view/access the project
     */
    private function userCanViewProject($project)
    {
        $user = auth()->user();
        
        // Project owner can always view
        if ($project->user_id === $user->id) {
            return true;
        }
        
        // For group projects, check if user is a member
        if ($project->type === 'group') {
            // Load members if not already loaded
            if (!$project->relationLoaded('members')) {
                $project->load('members');
            }
            
            // Check if user is a member (by user_id or email)
            foreach ($project->members as $member) {
                if (($member->user_id && $member->user_id == $user->id) || 
                    $member->email === $user->email) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Update project status
     */
    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Find the project
        $project = Project::findOrFail($id);
        
        // Check if user has permission to update this project
        $user = auth()->user();
        $hasPermission = false;
        
        // Project owner
        if ($project->user_id === $user->id) {
            $hasPermission = true;
        }
        
        // Project member with appropriate permissions
        $member = $project->members()->where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
        })->first();
        
        if ($member && in_array($member->role, ['Team Leader', 'team_leader', 'admin'])) {
            $hasPermission = true;
        }

        if (!$hasPermission) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update this project. Only the project owner and Team Leaders can update project status.'
                ], 403);
            }
            abort(403, 'You do not have permission to update this project. Only the project owner and Team Leaders can update project status.');
        }
        
        // Validate the status
        $request->validate([
            'status' => 'required|in:todo,planning,in-progress,completed,on-hold,cancelled'
        ]);
        
        // Handle time tracking based on status changes
        $updateData = ['status' => $request->status];
        
        // If changing to in-progress and not already started, set started_at
        if ($request->status === 'in-progress' && !$project->started_at) {
            $updateData['started_at'] = now();
        }
        
        // If changing to completed and not already completed, set completed_at and calculate total time
        if ($request->status === 'completed' && !$project->completed_at) {
            $updateData['completed_at'] = now();
            
            // Calculate total time spent if we have a start time
            if ($project->started_at) {
                $totalSeconds = $project->time_spent_seconds ?: 0;
                $sessionTime = $project->started_at->diffInSeconds(now());
                $updateData['time_spent_seconds'] = $totalSeconds + $sessionTime;
            }
        }
        
        // Update the project status and time tracking
        $project->update($updateData);

        // Get status display name for success message
        $statusNames = [
            'todo' => 'To Do',
            'planning' => 'Planning', 
            'in-progress' => 'In Progress',
            'completed' => 'Completed',
            'on-hold' => 'On Hold',
            'cancelled' => 'Cancelled'
        ];

        $statusDisplay = $statusNames[$request->status] ?? $request->status;

        // Return appropriate response based on request type
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Project status updated to {$statusDisplay}!"
            ]);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', "Project status updated to {$statusDisplay}!");
    }

    /**
     * Pause the project timer
     */
    public function pauseTimer(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Find the project
        $project = Project::findOrFail($id);
        
        // Check if user has permission to control this project's timer
        $user = auth()->user();
        $hasPermission = false;
        
        // Project member with appropriate permissions (Team Leader or Team Member)
        $member = $project->members()->where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
        })->first();
        
        if ($member && in_array($member->role, ['Team Leader', 'Team Member', 'admin'])) {
            $hasPermission = true;
        }

        if (!$hasPermission) {
            return response()->json([
                'error' => 'You do not have permission to control this project timer. Only Team Leaders and Team Members can control the timer.'
            ], 403);
        }

        if ($project->status !== 'in-progress' || $project->is_paused) {
            return response()->json(['error' => 'Cannot pause timer'], 400);
        }

        // Calculate time spent in current session and add to total
        if ($project->started_at) {
            $sessionTime = $project->started_at->diffInSeconds(now());
            $totalSeconds = ($project->time_spent_seconds ?: 0) + $sessionTime;
            
            $project->update([
                'is_paused' => true,
                'paused_at' => now(),
                'time_spent_seconds' => $totalSeconds
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Timer paused',
            'total_time' => $project->formatted_time_spent
        ]);
    }

    /**
     * Resume the project timer
     */
    public function resumeTimer(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Find the project
        $project = Project::findOrFail($id);
        
        // Check if user has permission to control this project's timer
        $user = auth()->user();
        $hasPermission = false;
        
        // Project member with appropriate permissions (Team Leader or Team Member)
        $member = $project->members()->where(function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('email', $user->email);
        })->first();
        
        if ($member && in_array($member->role, ['Team Leader', 'Team Member', 'admin'])) {
            $hasPermission = true;
        }

        if (!$hasPermission) {
            return response()->json([
                'error' => 'You do not have permission to control this project timer. Only Team Leaders and Team Members can control the timer.'
            ], 403);
        }

        if ($project->status !== 'in-progress' || !$project->is_paused) {
            return response()->json(['error' => 'Cannot resume timer'], 400);
        }

        $project->update([
            'is_paused' => false,
            'paused_at' => null,
            'started_at' => now() // Reset start time for new session
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Timer resumed'
        ]);
    }

    /**
     * Update a project member's role
     */
    public function updateMemberRole(Request $request, Project $project, ProjectMember $member)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'role' => 'required|string|in:Team Member,Team Leader'
        ]);

        // Check if user has permission to edit this project
        if (!$this->userCanEditProject($project)) {
            return response()->json(['error' => 'Unauthorized. Only Team Leaders can manage project members.'], 403);
        }

        // Verify the member belongs to this project
        if ($member->project_id !== $project->id) {
            return response()->json(['error' => 'Member not found in this project'], 404);
        }

        try {
            $member->update([
                'role' => $request->role
            ]);

            \Log::info('Member role updated', [
                'project_id' => $project->id,
                'member_id' => $member->id,
                'old_role' => $member->getOriginal('role'),
                'new_role' => $request->role,
                'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Member role updated successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to update member role', [
                'error' => $e->getMessage(),
                'project_id' => $project->id,
                'member_id' => $member->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update member role'
            ], 500);
        }
    }

    /**
     * Remove a member from the project
     */
    public function removeMember(Request $request, Project $project, ProjectMember $member)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Check if user has permission to edit this project
        if (!$this->userCanEditProject($project)) {
            return response()->json(['error' => 'Unauthorized. Only Team Leaders can manage project members.'], 403);
        }

        // Verify the member belongs to this project
        if ($member->project_id !== $project->id) {
            return response()->json(['error' => 'Member not found in this project'], 404);
        }

        try {
            $memberName = $member->name;
            $member->delete();

            \Log::info('Member removed from project', [
                'project_id' => $project->id,
                'member_name' => $memberName,
                'removed_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Member removed successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to remove member', [
                'error' => $e->getMessage(),
                'project_id' => $project->id,
                'member_id' => $member->id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to remove member'
            ], 500);
        }
    }

    // API method to get projects for dynamic updates
    public function getProjectsApi()
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        
        try {
            $user = auth()->user();
            
            $projects = Project::where(function($query) use ($user) {
                $query->where('user_id', $user->id) // Projects owned by user
                      ->orWhereHas('members', function($memberQuery) use ($user) {
                          $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                      ->orWhere('email', $user->email); // Fallback: check by email
                      });
            })->with(['tasks', 'members', 'user'])->get();

            // Group projects by status
            $projectsByStatus = [
                'todo' => $projects->where('status', 'todo')->values(),
                'in_progress' => $projects->where('status', 'in_progress')->values(),
                'completed' => $projects->where('status', 'completed')->values()
            ];

            return response()->json([
                'success' => true,
                'projects' => $projects,
                'projectsByStatus' => $projectsByStatus,
                'timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch projects',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // API method to update project status
    public function updateStatusApi(Request $request, $projectId)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'status' => 'required|in:todo,in_progress,completed'
        ]);

        try {
            $user = auth()->user();
            $project = Project::findOrFail($projectId);

            // Check if user has permission to update this project
            $hasPermission = false;
            
            // Project owner
            if ($project->user_id === $user->id) {
                $hasPermission = true;
            }
            
            // Project member with appropriate permissions
            $member = $project->members()->where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhere('email', $user->email);
            })->first();
            
            if ($member && in_array($member->role, ['Team Leader', 'admin'])) {
                $hasPermission = true;
            }

            if (!$hasPermission) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update this project'
                ], 403);
            }

            $project->update(['status' => $request->status]);

            \Log::info('Project status updated via API', [
                'project_id' => $project->id,
                'new_status' => $request->status,
                'updated_by' => $user->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Project status updated successfully',
                'project' => $project->load(['tasks', 'members', 'user'])
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to update project status via API', [
                'error' => $e->getMessage(),
                'project_id' => $projectId,
                'user_id' => auth()->id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update project status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resolve project task assignment from role-based to specific user identifier
     */
    private function resolveProjectTaskAssignment($assignedTo, $projectId)
    {
        // If it's already a valid email, keep it
        if (filter_var($assignedTo, FILTER_VALIDATE_EMAIL)) {
            return $assignedTo;
        }
        
        // If it's numeric (user ID), keep it
        if (is_numeric($assignedTo)) {
            return $assignedTo;
        }
        
        $currentUser = auth()->user();
        if (!$currentUser) {
            return $assignedTo; // Keep original if no user context
        }
        
        // Get the project to check membership and roles
        $project = Project::with('members')->find($projectId);
        if (!$project) {
            return $assignedTo; // Keep original if project not found
        }
        
        // Handle role-based assignments like "You (Team Leader)", "You (Project Owner)", "You (Project Registrar)", etc.
        $rolePattern = '/You \((.+)\)/';
        if (preg_match($rolePattern, $assignedTo, $matches)) {
            $targetRole = $matches[1];
            
            // Special handling for "Project Registrar" - always refers to the project creator
            if ($targetRole === 'Project Registrar' || $targetRole === 'Project Owner') {
                // Check if current user is the project owner
                if ($project->user_id === $currentUser->id) {
                    return $currentUser->email;
                }
                // If not, find the actual project owner
                $projectOwner = \App\Models\User::find($project->user_id);
                return $projectOwner ? $projectOwner->email : $currentUser->email;
            }
            
            // For other roles, check if current user has this role in the project
            if ($project->members) {
                $userMember = $project->members->first(function($member) use ($currentUser) {
                    return $member->email === $currentUser->email || $member->user_id === $currentUser->id;
                });
                
                if ($userMember && $userMember->role === $targetRole) {
                    // Assign to the current user by email (most reliable)
                    return $currentUser->email;
                }
                
                // If current user doesn't have this role, find who does
                $targetMember = $project->members->first(function($member) use ($targetRole) {
                    return $member->role === $targetRole;
                });
                
                if ($targetMember) {
                    // Assign to the member with this role by email (if linked) or name
                    return $targetMember->email ?? $targetMember->name;
                }
            }
            
            // If we can't resolve the role, assign to current user as fallback
            return $currentUser->email;
        }
        
        // Handle partial name matches - try to find a project member by partial name
        if (!str_starts_with($assignedTo, 'You (')) {
            if ($project->members) {
                // Search for a member whose name contains the assignment text (case-insensitive)
                $matchingMember = $project->members->first(function($member) use ($assignedTo) {
                    return stripos($member->name, $assignedTo) !== false || 
                           stripos($assignedTo, $member->name) !== false;
                });
                
                if ($matchingMember) {
                    // Use email if available (linked user), otherwise full name
                    return $matchingMember->email ?? $matchingMember->name;
                }
            }
            
            // If no project member match, try to find any user with similar name
            $matchingUser = \App\Models\User::where(function($query) use ($assignedTo) {
                $query->where('name', 'like', "%{$assignedTo}%")
                      ->orWhere('email', 'like', "%{$assignedTo}%");
            })->first();
            
            if ($matchingUser) {
                return $matchingUser->email;
            }
        }
        
        // If we can't resolve anything, keep the original assignment
        return $assignedTo;
    }
}
