<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;

class TaskController extends Controller
{
    public function index()
    {
        // Make sure user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Get tasks for the current user with a cleaner approach:
        $tasks = Task::where(function($query) use ($user) {
            // Solo tasks created by the user (but NOT project tasks)
            $query->where(function($soloQuery) use ($user) {
                $soloQuery->where('user_id', $user->id)
                         ->where('task_type', 'solo')
                         ->whereNull('project_id'); // Ensure no project association
            })
            // OR Group tasks (without project) where user is a member
            ->orWhere(function($groupQuery) use ($user) {
                $groupQuery->where('task_type', 'group')
                          ->whereNull('project_id')
                          ->where(function($memberQuery) use ($user) {
                              $memberQuery->whereJsonContains('group_members', [
                                  'user_id' => $user->id
                              ])
                              ->orWhereJsonContains('group_members', [
                                  'email' => $user->email
                              ]);
                          });
            })
            // OR Regular group tasks (non-project) created by the user
            ->orWhere(function($regularGroupQuery) use ($user) {
                $regularGroupQuery->where('user_id', $user->id)
                                 ->where('task_type', 'group')
                                 ->whereNull('project_id');
            })
            // OR Project tasks where user is specifically assigned (regardless of task_type)
            ->orWhere(function($projectQuery) use ($user) {
                $projectQuery->whereNotNull('project_id')
                           ->where(function($assignQuery) use ($user) {
                               // Check for various assignment formats including nickname handling
                               $assignQuery->where('assigned_to', $user->name)
                                          ->orWhere('assigned_to', $user->email)
                                          ->orWhere('assigned_to', (string)$user->id)
                                          // Handle potential nickname format in old assignments
                                          ->orWhere(function($nicknameQuery) use ($user) {
                                              if ($user->first_name && $user->last_name) {
                                                  $nameWithoutNickname = $user->first_name . ' ' . $user->last_name;
                                                  $nicknameQuery->where('assigned_to', $nameWithoutNickname)
                                                               ->orWhere('assigned_to', 'like', $nameWithoutNickname . ' (%');
                                              }
                                          })
                                          // Handle special project role assignments - check user's actual role
                                          ->orWhere(function($roleQuery) use ($user) {
                                              $roleQuery->where(function($ownerQuery) use ($user) {
                                                  // "You (Project Owner)" - check if user is project owner
                                                  $ownerQuery->where('assigned_to', 'You (Project Owner)')
                                                           ->whereExists(function($ownerCheck) use ($user) {
                                                               $ownerCheck->select(\DB::raw(1))
                                                                        ->from('projects')
                                                                        ->whereColumn('projects.id', 'tasks.project_id')
                                                                        ->where('projects.user_id', $user->id);
                                                           });
                                              })
                                              ->orWhere(function($registrarQuery) use ($user) {
                                                  // "You (Project Registrar)" - check if user is project owner or has registrar role
                                                  $registrarQuery->where('assigned_to', 'You (Project Registrar)')
                                                               ->where(function($registrarCheck) use ($user) {
                                                                   // User is project owner
                                                                   $registrarCheck->whereExists(function($ownerCheck) use ($user) {
                                                                       $ownerCheck->select(\DB::raw(1))
                                                                                ->from('projects')
                                                                                ->whereColumn('projects.id', 'tasks.project_id')
                                                                                ->where('projects.user_id', $user->id);
                                                                   })
                                                                   // OR user has registrar role in project members
                                                                   ->orWhereExists(function($memberCheck) use ($user) {
                                                                       $memberCheck->select(\DB::raw(1))
                                                                                 ->from('project_members')
                                                                                 ->whereColumn('project_members.project_id', 'tasks.project_id')
                                                                                 ->where(function($memberQuery) use ($user) {
                                                                                     $memberQuery->where('project_members.email', $user->email)
                                                                                               ->orWhere('project_members.user_id', $user->id);
                                                                                 })
                                                                                 ->where('project_members.role', 'Project Registrar');
                                                                   });
                                                               });
                                              })
                                              ->orWhere(function($leaderQuery) use ($user) {
                                                  // "You (Team Leader)" - check if user has team leader role
                                                  $leaderQuery->where('assigned_to', 'You (Team Leader)')
                                                            ->whereExists(function($leaderCheck) use ($user) {
                                                                $leaderCheck->select(\DB::raw(1))
                                                                           ->from('project_members')
                                                                           ->whereColumn('project_members.project_id', 'tasks.project_id')
                                                                           ->where(function($memberQuery) use ($user) {
                                                                               $memberQuery->where('project_members.email', $user->email)
                                                                                         ->orWhere('project_members.user_id', $user->id);
                                                                           })
                                                                           ->where('project_members.role', 'Team Leader');
                                                            });
                                              });
                                          });
                           });
            });
        })
        ->with(['project', 'user'])
        ->orderBy('due_date', 'asc')
        ->get();
        
        // Debug: Log task filtering details
        \Log::info('Task filtering for user', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'total_tasks' => $tasks->count(),
            'solo_tasks' => $tasks->where('task_type', 'solo')->count(),
            'group_tasks' => $tasks->where('task_type', 'group')->whereNull('project_id')->count(),
            'project_tasks' => $tasks->whereNotNull('project_id')->count(),
            'project_task_assignments' => $tasks->whereNotNull('project_id')->pluck('assigned_to', 'title')->toArray(),
            'project_task_details' => $tasks->whereNotNull('project_id')->map(function($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'assigned_to' => $task->assigned_to,
                    'status' => $task->status,
                    'project_id' => $task->project_id
                ];
            })->toArray()
        ]);

        // Group tasks by status for the kanban view
        $tasksByStatus = [
            'todo' => $tasks->where('status', 'todo'),
            'in-progress' => $tasks->where('status', 'in-progress'),
            'completed' => $tasks->where('status', 'completed'),
        ];

        return view('tasks', compact('user', 'tasks', 'tasksByStatus'));
    }

    /**
     * Get subtasks for a task via API for the main tasks view
     */
    public function getTaskSubtasks($taskId)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $task = $this->findAccessibleTask($taskId);
        
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        // Get all subtasks without restrictions
        $subtasks = collect($task->subtasks ?? [])->map(function ($subtask, $index) {
            return [
                'index' => $index,
                'name' => $subtask['name'] ?? $subtask['title'] ?? 'Unnamed Subtask',
                'status' => $subtask['status'] ?? 'pending',
                'assigned_to' => $subtask['assigned_to'] ?? null,
                'due_date' => $subtask['due_date'] ?? null,
                'completed_at' => $subtask['completed_at'] ?? null,
                'completed_by' => $subtask['completed_by'] ?? null
            ];
        })->values();

        return response()->json([
            'success' => true,
            'subtasks' => $subtasks
        ]);
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $task = $this->findAccessibleTask($id);
        
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        return response()->json(['success' => true, 'task' => $task]);
    }

    // Note: getAllSubtasksForCreator method removed due to strict authorization policy
    // Only assigned users can view/modify subtasks - no special creator privileges

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:solo,group',
            'status' => 'required|in:todo,in-progress,completed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable|string', // Add due_time validation
            'assigned_to' => 'nullable|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
            'owner_role' => 'required_if:task_type,group|in:team_member,team_leader',
            'group_members' => 'nullable|array',
            'group_members.*.name' => 'required_if:task_type,group|string|max:255',
            'group_members.*.email' => 'required_if:task_type,group|email|max:255',
            'group_members.*.role' => 'required_if:task_type,group|in:team_member,team_leader',
            'subtasks' => 'nullable|array',
            'subtasks.*.title' => 'required_with:subtasks|string|max:255',
            'subtasks.*.due_date' => 'nullable|date',
            'subtasks.*.assigned_to' => 'nullable|string|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240' // 10MB max per file
        ]);

        // Handle due_date and due_time combination
        if (isset($validated['due_date']) && !empty($validated['due_date'])) {
            if (isset($validated['due_time']) && !empty($validated['due_time'])) {
                // Combine date and time
                try {
                    $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                        $validated['due_date'] . ' ' . $validated['due_time'], 'Asia/Dhaka');
                    $validated['due_date'] = $dueDatetime;
                } catch (\Exception $e) {
                    // If time parsing fails, use end of day for the date
                    $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                        $validated['due_date'], 'Asia/Dhaka')->endOfDay();
                }
            } else {
                // If only date is provided, set to end of day
                $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                    $validated['due_date'], 'Asia/Dhaka')->endOfDay();
            }
        } else {
            // Handle empty due_date by setting it to null
            $validated['due_date'] = null;
        }
        
        // Remove due_time from validated data as it's now combined into due_date
        unset($validated['due_time']);

        // Process file uploads
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $filename = time() . '_' . $originalName;
                    $path = $file->storeAs('task-attachments', $filename, 'public');
                    $attachmentPaths[] = [
                        'original_name' => $originalName,
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType()
                    ];
                }
            }
        }

        // Handle assigned_to for group tasks and project tasks
        $assignedTo = $validated['assigned_to'] ?? '';
        if ($validated['task_type'] === 'group' && $assignedTo === 'yourself') {
            $assignedTo = auth()->user()->name ?? 'You (Task Registrar)';
        }
        
        // For project tasks, resolve role-based assignments to actual user identifiers
        if (!empty($validated['project_id']) && !empty($assignedTo)) {
            $assignedTo = $this->resolveProjectTaskAssignment($assignedTo, $validated['project_id']);
        }

        // Prepare group members array for group tasks
        $groupMembers = null;
        if ($validated['task_type'] === 'group') {
            $groupMembers = $validated['group_members'] ?? [];
            
            // Link group members to existing users if they exist
            foreach ($groupMembers as $index => $member) {
                if (isset($member['email'])) {
                    $existingUser = \App\Models\User::where('email', $member['email'])->first();
                    if ($existingUser) {
                        $groupMembers[$index]['user_id'] = $existingUser->id;
                        \Log::info('Group task member linked to existing user:', [
                            'task_email' => $member['email'],
                            'linked_user_id' => $existingUser->id
                        ]);
                    }
                }
            }
            
            // Add the task creator as a group member
            $creatorMember = [
                'name' => auth()->user()->name ?? 'Task Registrar',
                'email' => auth()->user()->email,
                'role' => $validated['owner_role'],
                'user_id' => auth()->id(), // Link creator to their user account
                'is_creator' => true
            ];
            
            // Add creator to the beginning of the array
            array_unshift($groupMembers, $creatorMember);
        }

        // Process subtasks
        $subtasks = null;
        if (isset($validated['subtasks']) && is_array($validated['subtasks'])) {
            $subtasks = array_map(function($subtask) {
                return [
                    'name' => $subtask['title'], // Map title to name for storage
                    'due_date' => $subtask['due_date'] ?? null,
                    'assigned_to' => $subtask['assigned_to'] ?? null,
                    'status' => 'todo', // Default status for new subtasks
                    'created_at' => now()->toDateTimeString(),
                    'completed_at' => null
                ];
            }, $validated['subtasks']);
        }

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'task_type' => $validated['task_type'],
            'status' => $validated['status'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'assigned_to' => $assignedTo,
            'project_id' => $validated['project_id'] ?? null,
            'group_members' => $groupMembers,
            'subtasks' => $subtasks,
            'attachments' => $attachmentPaths,
            'user_id' => auth()->id(),
        ]);

        // Log the creation activity
        $this->logActivity($task, 'created');

        // Return JSON response for AJAX submission
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'task' => $task, 'redirect' => route('tasks.index')]);
        }

        // Return redirect for regular form submission
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $task = $this->findAccessibleTask($id);
        
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'project_id' => 'sometimes|nullable|exists:projects,id',
            'status' => 'sometimes|required|in:todo,in-progress,completed',
            'priority' => 'sometimes|required|in:low,medium,high',
            'due_date' => 'sometimes|nullable|date',
            'due_time' => 'sometimes|nullable|string', // Add due_time validation
            'assigned_to' => 'sometimes|nullable|string|max:255',
        ]);

        // Handle due_date and due_time combination
        if (isset($validated['due_date']) && !empty($validated['due_date'])) {
            if (isset($validated['due_time']) && !empty($validated['due_time'])) {
                // Combine date and time
                try {
                    $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                        $validated['due_date'] . ' ' . $validated['due_time'], 'Asia/Dhaka');
                    $validated['due_date'] = $dueDatetime;
                } catch (\Exception $e) {
                    // If time parsing fails, use end of day for the date
                    $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                        $validated['due_date'], 'Asia/Dhaka')->endOfDay();
                }
            } else {
                // If only date is provided, set to end of day
                $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                    $validated['due_date'], 'Asia/Dhaka')->endOfDay();
            }
        } else {
            // Handle empty due_date by setting it to null
            $validated['due_date'] = null;
        }
        
        // Remove due_time from validated data as it's now combined into due_date
        unset($validated['due_time']);
        
        // Resolve project task assignment if being updated
        if (isset($validated['assigned_to']) && !empty($validated['assigned_to']) && $task->project_id) {
            $validated['assigned_to'] = $this->resolveProjectTaskAssignment($validated['assigned_to'], $task->project_id);
        }

        // Handle time tracking based on status changes
        $updateData = $validated;
        
        // If changing to in-progress and not already started, set started_at
        if (isset($validated['status']) && $validated['status'] === 'in-progress' && !$task->started_at) {
            $updateData['started_at'] = now();
        }
        
        // If changing to completed and not already completed, set completed_at and calculate total time
        if (isset($validated['status']) && $validated['status'] === 'completed' && !$task->completed_at) {
            $updateData['completed_at'] = now();
            
            // Calculate total time spent if we have a start time
            if ($task->started_at) {
                $totalSeconds = $task->time_spent_seconds ?: 0;
                $sessionTime = $task->started_at->diffInSeconds(now());
                $updateData['time_spent_seconds'] = $totalSeconds + $sessionTime;
                // Keep the original started_at time for reference, don't reset it
            }
        }

        $task->update($updateData);

        return response()->json(['success' => true, 'task' => $task->load('project')]);
    }

    public function destroy($task)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Handle both route model binding (Task object) and direct ID
        if (is_numeric($task)) {
            $task = Task::with('project.members')->find($task);
        } else {
            // Load relationships for authorization check
            $task->load('project.members');
        }
        
        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        // Check if the user can edit this task
        if (!$this->userCanEditTask($task)) {
            return response()->json(['error' => 'Unauthorized. Only Team Leaders can delete tasks.'], 403);
        }

        $task->delete();

        return response()->json(['success' => true]);
    }

    public function getTasks()
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        
        // Get tasks for the current user - this includes:
        // 1. Tasks created by the user (user_id = auth()->id())
        // 2. Project tasks (not solo tasks) assigned to the user (assigned_to matches user name/email)
        $tasks = Task::where(function($query) use ($user) {
            // Tasks created by the user
            $query->where('user_id', $user->id)
                  // OR project tasks (not solo tasks) assigned to the user
                  ->orWhere(function($subQuery) use ($user) {
                      $subQuery->whereNotNull('project_id')
                               ->where('task_type', '!=', 'solo')
                               ->where(function($assignQuery) use ($user) {
                                   $assignQuery->where('assigned_to', $user->name)
                                              ->orWhere('assigned_to', $user->email)
                                              ->orWhere('assigned_to', 'You (Project Owner)')
                                              ->orWhere('assigned_to', 'You (Project Registrar)');
                               });
                  });
        })
        ->with('project')
        ->orderBy('due_date', 'asc')
        ->get();

        return response()->json(['tasks' => $tasks]);
    }

    /**
     * Check if the current user has access to the task
     * Users have access if:
     * 1. They created the task (user_id matches)
     * 2. For project tasks only: The task is assigned to them (assigned_to matches their name/email)
     */
    private function userHasAccessToTask($task)
    {
        $user = auth()->user();
        
        // For solo tasks, only the creator has access (but not if it's a project task)
        if ($task->task_type === 'solo' && is_null($task->project_id)) {
            return $task->user_id === $user->id;
        }
        
        // For group tasks without project, creator or group member has access
        if ($task->task_type === 'group' && is_null($task->project_id)) {
            // User created the task
            if ($task->user_id === $user->id) {
                return true;
            }
            
            // User is in group_members
            if (is_array($task->group_members)) {
                foreach ($task->group_members as $member) {
                    if ((isset($member['user_id']) && $member['user_id'] == $user->id) ||
                        (isset($member['email']) && $member['email'] === $user->email)) {
                        return true;
                    }
                }
            }
            return false;
        }
        
        // For project tasks, ONLY specifically assigned users have access (not creators)
        if ($task->project_id) {
            // Direct assignment check with nickname handling
            $assignedTo = $task->assigned_to;
            
            if (!$assignedTo) {
                return false;
            }
            
            // Direct matches
            if ($assignedTo === $user->name || 
                $assignedTo === $user->email ||
                $assignedTo === (string)$user->id) {
                return true;
            }
            
            // Handle potential nickname format in old assignments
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
            
            // Check for special role assignments if user is a project member
            if (in_array($assignedTo, ['You (Project Owner)', 'You (Project Registrar)', 'You (Team Leader)'])) {
                // Check if user is a member of this project
                $isMember = \App\Models\ProjectMember::where('project_id', $task->project_id)
                    ->where(function($query) use ($user) {
                        $query->where('email', $user->email)
                              ->orWhere('user_id', $user->id);
                    })
                    ->exists();
                    
                return $isMember;
            }
            
            return false;
        }
        
        return false;
    }

    /**
     * Check if the current user can edit the task
     * User can edit if:
     * 1. For solo tasks: They are the task creator
     * 2. For group tasks: They are a Team Leader in the task or associated project
     */
    private function userCanEditTask($task)
    {
        return $task->canBeEditedBy(auth()->user());
    }

    /**
     * Find a task that the current user has access to
     */
    private function findAccessibleTask($id)
    {
        $user = auth()->user();
        
        return Task::where('id', $id)
            ->where(function($query) use ($user) {
                // Solo tasks created by the user (but NOT project tasks)
                $query->where(function($soloQuery) use ($user) {
                    $soloQuery->where('user_id', $user->id)
                             ->where('task_type', 'solo')
                             ->whereNull('project_id'); // Ensure no project association
                })
                // OR Group tasks (without project) created by or assigned to the user
                ->orWhere(function($groupQuery) use ($user) {
                    $groupQuery->where('task_type', 'group')
                              ->whereNull('project_id')
                              ->where(function($accessQuery) use ($user) {
                                  // Created by user OR user is in group_members
                                  $accessQuery->where('user_id', $user->id)
                                            ->orWhere(function($memberQuery) use ($user) {
                                                $memberQuery->whereJsonContains('group_members', [
                                                    'user_id' => $user->id
                                                ])
                                                ->orWhereJsonContains('group_members', [
                                                    'email' => $user->email
                                                ]);
                                            });
                              });
                })
                // OR Project tasks where user is specifically assigned (regardless of task_type)
                ->orWhere(function($projectQuery) use ($user) {
                    $projectQuery->whereNotNull('project_id')
                               ->where(function($assignQuery) use ($user) {
                                   // Check for various assignment formats including nickname handling
                                   $assignQuery->where('assigned_to', $user->name)
                                              ->orWhere('assigned_to', $user->email)
                                              ->orWhere('assigned_to', (string)$user->id)
                                              // Handle potential nickname format in old assignments
                                              ->orWhere(function($nicknameQuery) use ($user) {
                                                  if ($user->first_name && $user->last_name) {
                                                      $nameWithoutNickname = $user->first_name . ' ' . $user->last_name;
                                                      $nicknameQuery->where('assigned_to', $nameWithoutNickname)
                                                                   ->orWhere('assigned_to', 'like', $nameWithoutNickname . ' (%');
                                                  }
                                              })
                                              // Handle special project role assignments - check project membership or ownership
                                              ->orWhere(function($roleQuery) use ($user) {
                                                  $roleQuery->whereIn('assigned_to', [
                                                      'You (Project Owner)', 
                                                      'You (Project Registrar)',
                                                      'You (Team Leader)'
                                                  ])
                                                  ->where(function($accessCheck) use ($user) {
                                                      // User is project owner
                                                      $accessCheck->whereExists(function($ownerCheck) use ($user) {
                                                          $ownerCheck->select(\DB::raw(1))
                                                                   ->from('projects')
                                                                   ->whereColumn('projects.id', 'tasks.project_id')
                                                                   ->where('projects.user_id', $user->id);
                                                      })
                                                      // OR user is project member
                                                      ->orWhereExists(function($memberCheck) use ($user) {
                                                          $memberCheck->select(\DB::raw(1))
                                                                    ->from('project_members')
                                                                    ->whereColumn('project_members.project_id', 'tasks.project_id')
                                                                    ->where(function($memberQuery) use ($user) {
                                                                        $memberQuery->where('project_members.email', $user->email)
                                                                                  ->orWhere('project_members.user_id', $user->id);
                                                                    });
                                                      });
                                                  });
                                              });
                               });
                });
            })
            ->first();
    }

    /**
     * Show a specific task (View functionality)
     */
    public function showView(Task $task)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Check if the user has access to this task
        if (!$this->userHasAccessToTask($task)) {
            abort(403, 'Unauthorized access to this task.');
        }
        
        // Load task with related project (including project members) and comments
        $task->load(['project.members', 'threadedComments']);
        
        // Determine user's role if this is a group task
        $currentUserRole = null;
        $mySubtasks = collect();
        
        if ($task->task_type === 'group') {
            $currentUserId = auth()->id();
            
            // Find current user's role in this task
            if (is_array($task->group_members)) {
                foreach ($task->group_members as $member) {
                    if (isset($member['user_id']) && $member['user_id'] == $currentUserId) {
                        $currentUserRole = $member['role'] ?? 'Member';
                        break;
                    }
                }
            }
            
            // Filter subtasks assigned to current user (preserve indices)
            if (is_array($task->subtasks)) {
                $currentUser = auth()->user();
                
                foreach ($task->subtasks as $index => $subtask) {
                    $isAssigned = false;
                    
                    \Log::info('Checking subtask assignment', [
                        'subtask_index' => $index,
                        'subtask_name' => $subtask['name'] ?? $subtask['title'] ?? 'unnamed',
                        'subtask_assigned_to' => $subtask['assigned_to'] ?? 'unassigned',
                        'current_user_id' => $currentUser->id,
                        'current_user_name' => $currentUser->name,
                        'current_user_email' => $currentUser->email
                    ]);
                    
                    if (isset($subtask['assigned_to'])) {
                        $assignedTo = $subtask['assigned_to'];
                        
                        // Check by user ID
                        if (is_numeric($assignedTo) && $assignedTo == $currentUser->id) {
                            $isAssigned = true;
                            \Log::info('Match found: User ID');
                        }
                        // Check by name (exact match)
                        elseif ($assignedTo === $currentUser->name) {
                            $isAssigned = true;
                            \Log::info('Match found: User name');
                        }
                        // Check by email
                        elseif ($assignedTo === $currentUser->email) {
                            $isAssigned = true;
                            \Log::info('Match found: User email');
                        }
                        // Check if the assigned name contains the current user's name (flexible matching)
                        elseif (stripos($assignedTo, $currentUser->name) !== false && !empty($currentUser->name)) {
                            $isAssigned = true;
                            \Log::info('Match found: Name contains user name');
                        }
                        // Check if current user's name contains the assigned name (reverse check)
                        elseif (stripos($currentUser->name, $assignedTo) !== false && !empty($assignedTo)) {
                            $isAssigned = true;
                            \Log::info('Match found: User name contains assigned name');
                        }
                        // Check for "yourself" assignments which get converted
                        elseif ($assignedTo === 'yourself' || $assignedTo === 'You (Task Registrar)') {
                            $isAssigned = true;
                            \Log::info('Match found: yourself/Task Registrar');
                        }
                        // Check for variations of "You (user name/email)"
                        elseif (strpos($assignedTo, 'You (') === 0) {
                            $isAssigned = true;
                            \Log::info('Match found: You (...) pattern');
                        }
                        // TEMPORARY: Also check if task creator - this is more lenient
                        elseif ($task->user_id == $currentUser->id && $task->task_type === 'group') {
                            $isAssigned = true;
                            \Log::info('Match found: Task creator (temporary rule)');
                        }
                    }
                    
                    if ($isAssigned) {
                        // Add the original index to track position in the array
                        $subtaskWithIndex = $subtask;
                        $subtaskWithIndex['original_index'] = $index;
                        $mySubtasks->push($subtaskWithIndex);
                        
                        \Log::info('Added subtask to mySubtasks', [
                            'subtask_index' => $index,
                            'subtask_name' => $subtask['name'] ?? $subtask['title'] ?? 'unnamed',
                            'subtask_assigned_to' => $subtask['assigned_to'] ?? 'unassigned',
                            'original_index_set' => $index
                        ]);
                    }
                }
            }
        }
        
        \Log::info('Final mySubtasks collection before view', [
            'my_subtasks_count' => $mySubtasks->count(),
            'my_subtasks_data' => $mySubtasks->toArray()
        ]);
        
        return view('tasks.show', compact('task', 'currentUserRole', 'mySubtasks'));
    }

    /**
     * Show the edit form for a specific task
     */
    public function edit(Task $task)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Check if the user can edit this task
        if (!$this->userCanEditTask($task)) {
            // Log for debugging
            \Log::info('Edit access denied for user ' . auth()->user()->email . ' on task ' . $task->id);
            abort(403, 'Unauthorized access to this task. Only Team Leaders can edit tasks.');
        }
        
        // Load task with related project
        $task->load('project.members');
        
        // Determine current user's role
        $currentUserRole = null;
        $currentUserId = auth()->id();
        $currentUserEmail = auth()->user()->email;
        
        if ($task->task_type === 'group') {
            // For project tasks, check project members
            if ($task->project_id && $task->project) {
                foreach ($task->project->members as $member) {
                    if ($member->email === $currentUserEmail || ($member->user_id && $member->user_id == $currentUserId)) {
                        $currentUserRole = $member->role ?? 'Team Member';
                        break;
                    }
                }
            }
            
            // For standalone group tasks, check task's group_members
            if (!$currentUserRole && is_array($task->group_members)) {
                foreach ($task->group_members as $member) {
                    if (isset($member['user_id']) && $member['user_id'] == $currentUserId) {
                        $currentUserRole = $member['role'] === 'team_leader' ? 'Team Leader' : 'Team Member';
                        break;
                    }
                    if (isset($member['email']) && $member['email'] === $currentUserEmail) {
                        $currentUserRole = $member['role'] === 'team_leader' ? 'Team Leader' : 'Team Member';
                        break;
                    }
                }
            }
        } else {
            $currentUserRole = 'Task Owner';
        }
        
        return view('tasks.edit', compact('task', 'currentUserRole'));
    }

    /**
     * Update a specific task from web form
     */
    public function updateWeb(Request $request, Task $task)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Check if the user can edit this task
        if (!$this->userCanEditTask($task)) {
            abort(403, 'Unauthorized access to this task. Only Team Leaders can edit tasks.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'task_type' => 'required|in:solo,group',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:todo,in-progress,completed',
            'due_date' => 'nullable|string',
            'due_time' => 'nullable|string',
            'assigned_to' => 'nullable|string|max:255',
            'group_members' => 'nullable|array',
            'group_members.*.name' => 'required_if:task_type,group|string|max:255',
            'group_members.*.email' => 'required_if:task_type,group|email|max:255',
            'group_members.*.role' => 'required_if:task_type,group|in:team_member,team_leader',
            'subtasks' => 'nullable|array',
            'subtasks.*.title' => 'required_with:subtasks|string|max:255',
            'subtasks.*.description' => 'nullable|string',
            'subtasks.*.assigned_to' => 'nullable|string|max:255',
            'subtasks.*.due_date' => 'nullable|string',
            'subtasks.*.due_time' => 'nullable|string',
        ]);

        // Debug: Log request data for troubleshooting
        \Log::info('TaskController@updateWeb - Request debug:', [
            'task_id' => $task->id,
            'due_date_raw' => $request->input('due_date'),
            'due_time_raw' => $request->input('due_time'),
            'current_task_due_date' => $task->due_date ? $task->due_date->toDateTimeString() : null,
        ]);

        // Handle due_date and due_time combination
        if (isset($validated['due_date']) && !empty($validated['due_date'])) {
            if (isset($validated['due_time']) && !empty($validated['due_time'])) {
                // Combine date and time
                try {
                    $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                        $validated['due_date'] . ' ' . $validated['due_time'], 'Asia/Dhaka');
                    $validated['due_date'] = $dueDatetime;
                } catch (\Exception $e) {
                    // If time parsing fails, use end of day for the date
                    $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                        $validated['due_date'], 'Asia/Dhaka')->endOfDay();
                }
            } else {
                // If only date is provided, set to end of day
                $validated['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                    $validated['due_date'], 'Asia/Dhaka')->endOfDay();
            }
        } else {
            // Handle empty due_date by setting it to null
            $validated['due_date'] = null;
        }
        
        // Remove due_time from validated data as it's now combined into due_date
        unset($validated['due_time']);

        // Debug: Log the processed datetime
        \Log::info('TaskController@updateWeb - After datetime processing:', [
            'task_id' => $task->id,
            'processed_due_date' => $validated['due_date'] ? 
                (is_object($validated['due_date']) ? $validated['due_date']->toDateTimeString() : $validated['due_date']) : null,
        ]);

        // Handle group members linking for group tasks
        if ($validated['task_type'] === 'group' && isset($validated['group_members'])) {
            $groupMembers = $validated['group_members'];
            
            // Link group members to existing users if they exist
            foreach ($groupMembers as $index => $member) {
                if (isset($member['email'])) {
                    $existingUser = \App\Models\User::where('email', $member['email'])->first();
                    if ($existingUser) {
                        $groupMembers[$index]['user_id'] = $existingUser->id;
                        \Log::info('Group task member linked to existing user during update:', [
                            'task_id' => $task->id,
                            'task_email' => $member['email'],
                            'linked_user_id' => $existingUser->id
                        ]);
                    }
                }
            }
            
            $validated['group_members'] = $groupMembers;
        }

        // Handle time tracking based on status changes
        $updateData = $validated;
        
        // Process subtasks - convert title to name for storage and handle datetime
        if (isset($updateData['subtasks']) && is_array($updateData['subtasks'])) {
            $updateData['subtasks'] = array_map(function($subtask) {
                if (isset($subtask['title'])) {
                    $subtask['name'] = $subtask['title']; // Map title to name for storage
                    unset($subtask['title']); // Remove title field
                }
                
                // Handle subtask due_date and due_time combination
                if (isset($subtask['due_date']) && !empty($subtask['due_date'])) {
                    if (isset($subtask['due_time']) && !empty($subtask['due_time'])) {
                        // Combine date and time
                        try {
                            $dueDatetime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
                                $subtask['due_date'] . ' ' . $subtask['due_time'], 'Asia/Dhaka');
                            $subtask['due_date'] = $dueDatetime->toDateTimeString();
                        } catch (\Exception $e) {
                            // If time parsing fails, use end of day for the date
                            $subtask['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                                $subtask['due_date'], 'Asia/Dhaka')->endOfDay()->toDateTimeString();
                        }
                    } else {
                        // If only date is provided, set to end of day
                        $subtask['due_date'] = \Carbon\Carbon::createFromFormat('Y-m-d', 
                            $subtask['due_date'], 'Asia/Dhaka')->endOfDay()->toDateTimeString();
                    }
                } elseif (isset($subtask['due_date']) && empty($subtask['due_date'])) {
                    // Handle empty due_date by setting it to null
                    $subtask['due_date'] = null;
                }
                
                // Remove due_time from subtask data as it's now combined into due_date
                unset($subtask['due_time']);
                
                return $subtask;
            }, $updateData['subtasks']);
        }
        
        // If changing to in-progress and not already started, set started_at
        if ($validated['status'] === 'in-progress' && !$task->started_at) {
            $updateData['started_at'] = now();
        }
        
        // If changing to completed and not already completed, set completed_at and calculate total time
        if ($validated['status'] === 'completed' && !$task->completed_at) {
            $updateData['completed_at'] = now();
            
            // Calculate total time spent if we have a start time
            if ($task->started_at) {
                $totalSeconds = $task->time_spent_seconds ?: 0;
                $totalSeconds += now()->diffInSeconds($task->started_at);
                $updateData['time_spent_seconds'] = $totalSeconds;
            }
        }

        $task->update($updateData);

        // Log the update activity
        $this->logActivity($task, 'updated');

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully!');
    }

    /**
     * Update task status
     */
    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        // Find the task and check access
        $task = $this->findAccessibleTask($id);
        
        if (!$task) {
            abort(404, 'Task not found');
        }
        
        // Validate the status
        $request->validate([
            'status' => 'required|in:todo,in-progress,completed'
        ]);
        
        // Handle time tracking based on status changes
        $updateData = ['status' => $request->status];
        
        // If changing to in-progress and not already started, set started_at
        if ($request->status === 'in-progress' && !$task->started_at) {
            $updateData['started_at'] = now();
        }
        
        // If changing to completed and not already completed, set completed_at and calculate total time
        if ($request->status === 'completed' && !$task->completed_at) {
            $updateData['completed_at'] = now();
            
            // Calculate total time spent if we have a start time
            if ($task->started_at) {
                $totalSeconds = $task->time_spent_seconds ?: 0;
                $sessionTime = $task->started_at->diffInSeconds(now());
                $updateData['time_spent_seconds'] = $totalSeconds + $sessionTime;
                // Keep the original started_at time for reference, don't reset it
            }
        }
        
        // Update the task status and time tracking
        $oldStatus = $task->status;
        $task->update($updateData);

        // Log the activity with more specific actions
        if ($oldStatus !== $request->status) {
            if ($request->status === 'in-progress' && $oldStatus === 'todo') {
                $this->logActivity($task, 'started');
            } elseif ($request->status === 'completed') {
                $this->logActivity($task, 'completed');
            } else {
                $this->logActivity($task, 'status_changed', [
                    'from' => $oldStatus,
                    'to' => $request->status
                ]);
            }
        }

        // Get status display name for success message
        $statusNames = [
            'todo' => 'To Do',
            'in-progress' => 'In Progress',
            'completed' => 'Completed'
        ];

        $statusDisplay = $statusNames[$request->status] ?? $request->status;

        return redirect()->route('tasks.show', $task)
            ->with('success', "Task status updated to {$statusDisplay}!");
    }

    /**
     * Pause the task timer
     */
    public function pauseTimer(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $task = $this->findAccessibleTask($id);

        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        if ($task->status !== 'in-progress' || $task->is_paused) {
            return response()->json(['error' => 'Cannot pause timer'], 400);
        }

        // Calculate time spent in current session and add to total
        if ($task->started_at) {
            $sessionTime = $task->started_at->diffInSeconds(now());
            $totalSeconds = ($task->time_spent_seconds ?: 0) + $sessionTime;
            
            $task->update([
                'is_paused' => true,
                'paused_at' => now(),
                'time_spent_seconds' => $totalSeconds
            ]);
            
            // Log the activity
            $this->logActivity($task, 'paused');
        }

        return response()->json([
            'success' => true,
            'message' => 'Timer paused',
            'total_time' => $task->formatted_time_spent
        ]);
    }

    /**
     * Resume the task timer
     */
    public function resumeTimer(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $task = $this->findAccessibleTask($id);

        if (!$task) {
            return response()->json(['error' => 'Task not found'], 404);
        }

        if ($task->status !== 'in-progress' || !$task->is_paused) {
            return response()->json(['error' => 'Cannot resume timer'], 400);
        }

        $task->update([
            'is_paused' => false,
            'paused_at' => null,
            'started_at' => now() // Reset start time for new session
        ]);

        // Log the activity
        $this->logActivity($task, 'resumed');

        return response()->json([
            'success' => true,
            'message' => 'Timer resumed'
        ]);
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
            
            // If we can't resolve the role, assign to current user as fallback
            return $currentUser->email;
        }
        
        // Handle partial name matches - try to find a project member by partial name
        if (!str_starts_with($assignedTo, 'You (')) {
            // Search for a member whose name contains the assignment text (case-insensitive)
            $matchingMember = $project->members->first(function($member) use ($assignedTo) {
                return stripos($member->name, $assignedTo) !== false || 
                       stripos($assignedTo, $member->name) !== false;
            });
            
            if ($matchingMember) {
                // Use email if available (linked user), otherwise full name
                return $matchingMember->email ?? $matchingMember->name;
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

    // API method to get tasks for dynamic updates
    public function getTasksApi()
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        
        try {
            $tasks = Task::where(function($query) use ($user) {
                // Solo tasks created by the user (but NOT project tasks)
                $query->where(function($soloQuery) use ($user) {
                    $soloQuery->where('user_id', $user->id)
                             ->where('task_type', 'solo')
                             ->whereNull('project_id');
                })
                // OR Group tasks (without project) where user is a member
                ->orWhere(function($groupQuery) use ($user) {
                    $groupQuery->where('task_type', 'group')
                              ->whereNull('project_id')
                              ->where(function($memberQuery) use ($user) {
                                  $memberQuery->whereJsonContains('group_members', [
                                      'user_id' => $user->id
                                  ])
                                  ->orWhereJsonContains('group_members', [
                                      'email' => $user->email
                                  ]);
                              });
                })
                // OR Regular group tasks (non-project) created by the user
                ->orWhere(function($regularGroupQuery) use ($user) {
                    $regularGroupQuery->where('user_id', $user->id)
                                     ->where('task_type', 'group')
                                     ->whereNull('project_id');
                })
                // OR Project tasks where user is specifically assigned
                ->orWhere(function($projectQuery) use ($user) {
                    $projectQuery->whereNotNull('project_id')
                               ->where(function($assignQuery) use ($user) {
                                   $assignQuery->where('assigned_to', $user->email)
                                             ->orWhere('assigned_to', $user->name)
                                             ->orWhere('assigned_to', 'like', "You ({$user->name})")
                                             ->orWhere('assigned_to', 'like', "You ({$user->email})")
                                             // Handle role-based assignments
                                             ->orWhere(function($roleQuery) use ($user) {
                                                 $roleQuery->where(function($ownerQuery) use ($user) {
                                                     // "You (Project Owner)" - check if user is project owner
                                                     $ownerQuery->where('assigned_to', 'You (Project Owner)')
                                                              ->whereExists(function($ownerCheck) use ($user) {
                                                                  $ownerCheck->select(\DB::raw(1))
                                                                           ->from('projects')
                                                                           ->whereColumn('projects.id', 'tasks.project_id')
                                                                           ->where('projects.user_id', $user->id);
                                                              });
                                                 })
                                                 ->orWhere(function($registrarQuery) use ($user) {
                                                     // "You (Project Registrar)" - check if user is project owner or has registrar role
                                                     $registrarQuery->where('assigned_to', 'You (Project Registrar)')
                                                                  ->where(function($registrarCheck) use ($user) {
                                                                      // User is project owner
                                                                      $registrarCheck->whereExists(function($ownerCheck) use ($user) {
                                                                          $ownerCheck->select(\DB::raw(1))
                                                                                   ->from('projects')
                                                                                   ->whereColumn('projects.id', 'tasks.project_id')
                                                                                   ->where('projects.user_id', $user->id);
                                                                      })
                                                                      // OR user has registrar role in project members
                                                                      ->orWhereExists(function($memberCheck) use ($user) {
                                                                          $memberCheck->select(\DB::raw(1))
                                                                                    ->from('project_members')
                                                                                    ->whereColumn('project_members.project_id', 'tasks.project_id')
                                                                                    ->where(function($memberQuery) use ($user) {
                                                                                        $memberQuery->where('project_members.email', $user->email)
                                                                                                  ->orWhere('project_members.user_id', $user->id);
                                                                                    })
                                                                                    ->where('project_members.role', 'Project Registrar');
                                                                      });
                                                                  });
                                                 })
                                                 ->orWhere(function($leaderQuery) use ($user) {
                                                     // "You (Team Leader)" - check if user has team leader role
                                                     $leaderQuery->where('assigned_to', 'You (Team Leader)')
                                                               ->whereExists(function($leaderCheck) use ($user) {
                                                                   $leaderCheck->select(\DB::raw(1))
                                                                            ->from('project_members')
                                                                            ->whereColumn('project_members.project_id', 'tasks.project_id')
                                                                            ->where(function($memberQuery) use ($user) {
                                                                                $memberQuery->where('project_members.email', $user->email)
                                                                                          ->orWhere('project_members.user_id', $user->id);
                                                                            })
                                                                            ->where('project_members.role', 'Team Leader');
                                                               });
                                                 });
                                             });
                               });
                });
            })
            ->with(['project', 'user'])
            ->orderBy('due_date', 'asc')
            ->get();

            // Group tasks by status
            $tasksByStatus = [
                'todo' => $tasks->where('status', 'todo')->values(),
                'in_progress' => $tasks->where('status', 'in_progress')->values(),
                'completed' => $tasks->where('status', 'completed')->values()
            ];

            return response()->json([
                'success' => true,
                'tasks' => $tasks,
                'tasksByStatus' => $tasksByStatus,
                'timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // API method to update task status
    public function updateStatusApi(Request $request, $taskId)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'status' => 'required|in:todo,in_progress,completed'
        ]);

        try {
            $user = auth()->user();
            $task = Task::findOrFail($taskId);

            // Check if user has permission to update this task
            $hasPermission = false;
            
            // Task creator
            if ($task->user_id === $user->id) {
                $hasPermission = true;
            }
            
            // Group task member
            if ($task->task_type === 'group' && !empty($task->group_members)) {
                foreach ($task->group_members as $member) {
                    if (isset($member['user_id']) && $member['user_id'] == $user->id) {
                        $hasPermission = true;
                        break;
                    }
                    if (isset($member['email']) && $member['email'] === $user->email) {
                        $hasPermission = true;
                        break;
                    }
                }
            }
            
            // Project task assigned user with nickname handling
            if ($task->project_id) {
                $assignedTo = $task->assigned_to;
                
                if ($assignedTo === $user->email ||
                    $assignedTo === $user->name ||
                    $assignedTo === (string)$user->id) {
                    $hasPermission = true;
                }
                
                // Handle potential nickname format in old assignments
                if (!$hasPermission && $user->first_name && $user->last_name) {
                    $nameWithoutNickname = $user->first_name . ' ' . $user->last_name;
                    if ($assignedTo === $nameWithoutNickname || 
                        str_starts_with($assignedTo, $nameWithoutNickname . ' (')) {
                        $hasPermission = true;
                    }
                }
                
                // Fallback: check if the assigned name (removing any nickname) matches the user's current name
                if (!$hasPermission) {
                    $cleanAssignedName = preg_replace('/\s*\([^)]*\)$/', '', $assignedTo);
                    if ($cleanAssignedName === $user->name) {
                        $hasPermission = true;
                    }
                }
            }

            if (!$hasPermission) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to update this task'
                ], 403);
            }

            $task->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Task status updated successfully',
                'task' => $task->load(['project', 'user'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update task status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Log activity for a task
     */
    private function logActivity($task, $action, $details = [])
    {
        $user = auth()->user();
        
        // Get current activity logs or initialize empty array
        $activityLogs = $task->activity_logs ?: [];
        
        // Create new log entry
        $logEntry = [
            'action' => $action,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_id' => $user->id,
            'timestamp' => now()->toISOString(),
            'details' => $details
        ];
        
        // Add new entry to the beginning of the array (most recent first)
        array_unshift($activityLogs, $logEntry);
        
        // Keep only the last 50 activities to prevent data from growing too large
        $activityLogs = array_slice($activityLogs, 0, 50);
        
        // Update the task with new activity logs
        $task->update(['activity_logs' => $activityLogs]);
    }

    /**
     * Check if user can update the given task
     */
    private function userCanUpdateTask(Task $task, $user)
    {
        // Task creator can always update
        if ($task->user_id == $user->id) {
            return true;
        }

        // For project tasks, check if user is assigned
        if ($task->project_id) {
            return $task->assigned_to === $user->email || 
                   $task->assigned_to === $user->name || 
                   $task->assigned_to === (string)$user->id;
        }

        // For group tasks, check if user is a member
        if ($task->task_type === 'group' && $task->group_members) {
            foreach ($task->group_members as $member) {
                if (isset($member['user_id']) && $member['user_id'] == $user->id) {
                    return true;
                }
                if (isset($member['email']) && $member['email'] === $user->email) {
                    return true;
                }
            }
        }

        return false;
    }

}
