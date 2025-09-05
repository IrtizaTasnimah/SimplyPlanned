<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Make sure user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        try {
            // Get statistics - Include projects and tasks where user is owner, member, or team leader
        $totalProjects = Project::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Projects created by user
                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->count();
        
        $completedProjects = Project::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Projects created by user
                                      ->orWhereHas('members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'completed')->count();
        
        $inProgressProjects = Project::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Projects created by user
                                      ->orWhereHas('members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'in_progress')->count();
        
        $todoProjects = Project::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Projects created by user
                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->where('status', 'todo')->count();

        $totalTasks = Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })->count();
        
        $completedTasks = Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->where('status', 'completed')->count();
        
        $inProgressTasks = Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->where('status', 'in_progress')->count();
        
        $pendingTasks = Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->where('status', 'pending')->count();

        // Get overdue tasks - Include tasks from projects where user is owner or member
        $overdueTasks = Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                       ->where('due_date', '<', now())
                       ->where('status', '!=', 'completed')
                       ->with('project')
                       ->get();

        // Get upcoming deadlines (next 7 days) - Include tasks from projects where user is owner or member
        $upcomingDeadlines = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->whereBetween('due_date', [now(), now()->addDays(7)])
                            ->where('status', '!=', 'completed')
                            ->with('project')
                            ->orderBy('due_date', 'asc')
                            ->get();

        // Get productivity over last 30 days - Include tasks from projects where user is owner or member
        $productivityData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $tasksCompleted = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                             ->where('status', 'completed')
                             ->whereDate('updated_at', $date)
                             ->count();
            
            $productivityData[] = [
                'date' => $date->format('M d'),
                'tasks_completed' => $tasksCompleted
            ];
        }

        // Get project status distribution - Include projects where user is owner or member
        $projectStatusData = [
            'todo' => $todoProjects,
            'in_progress' => $inProgressProjects,
            'completed' => $completedProjects
        ];

        // Get task priority distribution - Include tasks from projects where user is owner or member
        $taskPriorityData = [
            'low' => Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })->where('priority', 'low')->count(),
            'medium' => Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })->where('priority', 'medium')->count(),
            'high' => Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })->where('priority', 'high')->count(),
            'urgent' => Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })->where('priority', 'urgent')->count(),
        ];

        // Calculate completion rates
        $projectCompletionRate = $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100, 1) : 0;
        $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        // Get completed tasks and projects for the reports view - Include projects/tasks where user is owner or member
        $completedTasksCollection = Task::where(function($query) use ($user) {
                                        $query->where('user_id', $user->id) // Tasks created by user
                                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                            ->orWhere('email', $user->email); // Also check by email
                                              });
                                    })
            ->where('status', 'completed')
            ->with('project')
            ->orderBy('updated_at', 'desc')
            ->get();
        
        $completedProjectsCollection = Project::where(function($query) use ($user) {
                                            $query->where('user_id', $user->id) // Projects created by user
                                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                                ->orWhere('email', $user->email); // Also check by email
                                                  });
                                        })
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Create taskStats and projectStats arrays to match the view expectations
        $taskStats = [
            'total' => $totalTasks,
            'completed' => $completedTasks,
            'in_progress' => $inProgressTasks,
            'pending' => $pendingTasks,
            'completion_rate' => $taskCompletionRate,
            'total_time_spent' => Task::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Tasks created by user
                                          ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                ->where('status', 'completed')
                ->sum('time_spent_seconds') ?? 0
        ];
        
        $projectStats = [
            'total' => $totalProjects,
            'completed' => $completedProjects,
            'in_progress' => $inProgressProjects,
            'todo' => $todoProjects,
            'completion_rate' => $projectCompletionRate,
            'total_time_spent' => Project::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Projects created by user
                                          ->orWhereHas('members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                ->where('status', 'completed')
                ->sum('time_spent_seconds') ?? 0
        ];

        return view('reports', [
            'user' => $user,
            'totalProjects' => $totalProjects,
            'inProgressProjects' => $inProgressProjects,
            'todoProjects' => $todoProjects,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasksCollection, // Use the collection for tasks
            'completedProjects' => $completedProjectsCollection, // Use the collection for projects
            'inProgressTasks' => $inProgressTasks,
            'pendingTasks' => $pendingTasks,
            'overdueTasks' => $overdueTasks,
            'upcomingDeadlines' => $upcomingDeadlines,
            'productivityData' => $productivityData,
            'projectStatusData' => $projectStatusData,
            'taskPriorityData' => $taskPriorityData,
            'projectCompletionRate' => $projectCompletionRate,
            'taskCompletionRate' => $taskCompletionRate,
            'taskStats' => $taskStats,
            'projectStats' => $projectStats,
            // Add numeric counts for statistics
            'completedProjectsCount' => $completedProjects,
            'completedTasksCount' => $completedTasks
        ]);
        
        } catch (\Exception $e) {
            // Handle any errors gracefully
            \Log::error('Reports page error: ' . $e->getMessage());
            
            return view('reports', [
                'user' => $user,
                'completedTasks' => collect([]),
                'completedProjects' => collect([]),
                'taskStats' => ['total' => 0, 'completed' => 0, 'completion_rate' => 0, 'total_time_spent' => 0],
                'projectStats' => ['total' => 0, 'completed' => 0, 'completion_rate' => 0, 'total_time_spent' => 0],
                'totalProjects' => 0,
                'inProgressProjects' => 0,
                'todoProjects' => 0,
                'totalTasks' => 0,
                'inProgressTasks' => 0,
                'pendingTasks' => 0,
                'overdueTasks' => collect([]),
                'upcomingDeadlines' => collect([]),
                'productivityData' => [],
                'projectStatusData' => ['todo' => 0, 'in_progress' => 0, 'completed' => 0],
                'taskPriorityData' => ['low' => 0, 'medium' => 0, 'high' => 0, 'urgent' => 0],
                'projectCompletionRate' => 0,
                'taskCompletionRate' => 0,
                'completedProjectsCount' => 0,
                'completedTasksCount' => 0
            ]);
        }
    }

    // API endpoint for dynamic reports updates
    public function getData()
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        
        try {
            // Get all the same data as the main index method - Include projects and tasks where user is owner or member
            $totalProjects = Project::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Projects created by user
                                      ->orWhereHas('members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })->count();
            
            $completedProjects = Project::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Projects created by user
                                          ->orWhereHas('members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                                ->where('status', 'completed')->count();
            
            $inProgressProjects = Project::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Projects created by user
                                          ->orWhereHas('members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                                ->where('status', 'in_progress')->count();
            
            $todoProjects = Project::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Projects created by user
                                      ->orWhereHas('members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'todo')->count();

            $totalTasks = Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->count();
            
            $completedTasks = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'completed')->count();
            
            $inProgressTasks = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'in_progress')->count();
            
            $pendingTasks = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                            ->where('status', 'pending')->count();

            $overdueTasks = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                           ->where('due_date', '<', now())
                           ->where('status', '!=', 'completed')
                           ->with('project')
                           ->get();

            $upcomingDeadlines = Task::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Tasks created by user
                                          ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                                ->whereBetween('due_date', [now(), now()->addDays(7)])
                                ->where('status', '!=', 'completed')
                                ->with('project')
                                ->orderBy('due_date', 'asc')
                                ->get();

            // Get productivity data - Include tasks from projects where user is owner or member
            $productivityData = [];
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $tasksCompleted = Task::where(function($query) use ($user) {
                                    $query->where('user_id', $user->id) // Tasks created by user
                                          ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                              $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                        ->orWhere('email', $user->email); // Also check by email
                                          });
                                })
                                 ->where('status', 'completed')
                                 ->whereDate('updated_at', $date)
                                 ->count();
                
                $productivityData[] = [
                    'date' => $date->format('M d'),
                    'tasks_completed' => $tasksCompleted
                ];
            }

            $projectStatusData = [
                'todo' => $todoProjects,
                'in_progress' => $inProgressProjects,
                'completed' => $completedProjects
            ];

            $taskPriorityData = [
                'low' => Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->where('priority', 'low')->count(),
                'medium' => Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->where('priority', 'medium')->count(),
                'high' => Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->where('priority', 'high')->count(),
                'urgent' => Task::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Tasks created by user
                                  ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })->where('priority', 'urgent')->count(),
            ];

            $projectCompletionRate = $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100, 1) : 0;
            $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

            return response()->json([
                'success' => true,
                'stats' => [
                    'totalProjects' => $totalProjects,
                    'completedProjects' => $completedProjects,
                    'inProgressProjects' => $inProgressProjects,
                    'todoProjects' => $todoProjects,
                    'totalTasks' => $totalTasks,
                    'completedTasks' => $completedTasks,
                    'inProgressTasks' => $inProgressTasks,
                    'pendingTasks' => $pendingTasks,
                    'projectCompletionRate' => $projectCompletionRate,
                    'taskCompletionRate' => $taskCompletionRate
                ],
                'overdueTasks' => $overdueTasks,
                'upcomingDeadlines' => $upcomingDeadlines,
                'productivityData' => $productivityData,
                'projectStatusData' => $projectStatusData,
                'taskPriorityData' => $taskPriorityData,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to fetch reports data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // API endpoint to mark task as complete - Allow users to complete tasks from projects they are members of
    public function completeTask($taskId)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = auth()->user();

        try {
            $task = Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                   ->where('id', $taskId)
                   ->firstOrFail();
            
            $task->update(['status' => 'completed']);
            
            return response()->json([
                'success' => true,
                'message' => 'Task completed successfully',
                'task' => $task
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getProductivityData(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        $days = $request->get('days', 30);
        $productivityData = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $tasksCompleted = Task::where(function($query) use ($user) {
                                $query->where('user_id', $user->id) // Tasks created by user
                                      ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                          $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                                    ->orWhere('email', $user->email); // Also check by email
                                      });
                            })
                             ->where('status', 'completed')
                             ->whereDate('updated_at', $date)
                             ->count();
            
            $productivityData[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('M d'),
                'tasks_completed' => $tasksCompleted
            ];
        }

        return response()->json(['data' => $productivityData]);
    }

    public function export(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $type = $request->get('type', 'projects');
        $user = auth()->user();

        if ($type === 'projects') {
            // Include projects created by user OR where user is a member
            $projects = Project::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Projects created by user
                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                              ->with('tasks')
                              ->get();

            $csvData = [];
            $csvData[] = ['Name', 'Description', 'Status', 'Priority', 'Type', 'Start Date', 'End Date', 'Tasks Count'];

            foreach ($projects as $project) {
                $csvData[] = [
                    $project->name,
                    $project->description,
                    $project->status,
                    $project->priority,
                    $project->type,
                    $project->start_date,
                    $project->end_date,
                    $project->tasks->count()
                ];
            }

            $filename = 'projects_export_' . now()->format('Y-m-d') . '.csv';
        } else {
            // Include tasks created by user OR from projects where user is a member
            $tasks = Task::where(function($query) use ($user) {
                        $query->where('user_id', $user->id) // Tasks created by user
                              ->orWhereHas('project.members', function($memberQuery) use ($user) {
                                  $memberQuery->where('user_id', $user->id) // Tasks from projects where user is a member
                                            ->orWhere('email', $user->email); // Also check by email
                              });
                    })
                        ->with('project')
                        ->get();

            $csvData = [];
            $csvData[] = ['Title', 'Description', 'Status', 'Priority', 'Project', 'Due Date', 'Assigned To'];

            foreach ($tasks as $task) {
                $csvData[] = [
                    $task->title,
                    $task->description,
                    $task->status,
                    $task->priority,
                    $task->project ? $task->project->name : 'No Project',
                    $task->due_date,
                    $task->assigned_to
                ];
            }

            $filename = 'tasks_export_' . now()->format('Y-m-d') . '.csv';
        }

        // Generate CSV content
        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= '"' . implode('","', $row) . "\"\n";
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
