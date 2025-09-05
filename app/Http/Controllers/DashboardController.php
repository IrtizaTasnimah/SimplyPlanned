<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Make sure user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        
        $user = auth()->user();
        $currentDate = now('Asia/Dhaka');
        
        // Get dashboard statistics
        $stats = $this->getDashboardStats($user);
        
        // Get activity data
        $activities = $this->getRecentActivities($user);
        
        // Get upcoming deadlines
        $upcomingDeadlines = $this->getUpcomingDeadlines($user);
        
        // Get project progress
        $projectProgress = $this->getProjectProgress($user);
        
        // Get tasks by status for kanban
        $tasksByStatus = $this->getTasksByStatus($user);
        
        // Get detailed tasks
        $detailedTasks = $this->getDetailedTasks($user);
        
        // Get projects for dashboard
        $projects = $this->getProjectsForDashboard($user);
        
        // Get calendar data
        $calendarData = $this->getCalendarData($currentDate);
        
        // Get timeline data
        $timelineData = $this->getTimelineData($user);
        
        return view('dashboard', compact(
            'user', 
            'currentDate',
            'stats', 
            'activities', 
            'upcomingDeadlines', 
            'projectProgress',
            'tasksByStatus',
            'detailedTasks',
            'projects',
            'calendarData',
            'timelineData'
        ));
    }

    // API endpoint for dynamic dashboard updates
    public function getStats()
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        
        try {
            $stats = $this->getDashboardStats($user);
            $activities = $this->getRecentActivities($user);
            $upcomingDeadlines = $this->getUpcomingDeadlines($user);
            $projectProgress = $this->getProjectProgress($user);
            $tasksByStatus = $this->getTasksByStatus($user);

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'activities' => $activities,
                'upcomingDeadlines' => $upcomingDeadlines,
                'projectProgress' => $projectProgress,
                'tasksByStatus' => $tasksByStatus,
                'timestamp' => now('Asia/Dhaka')->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to fetch dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    private function getDashboardStats($user)
    {
        $today = now('Asia/Dhaka')->startOfDay();
        $weekStart = now('Asia/Dhaka')->startOfWeek();
        
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        // Get tasks due today (created by user OR assigned to user OR in user's projects)
        $tasksDueToday = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->whereDate('due_date', $today)
            ->get();
            
        $tasksOverdue = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('due_date', '<', $today)
            ->where('status', '!=', 'completed')
            ->count();
            
        // Get active projects (where user is member OR creator)
        $activeProjects = Project::whereIn('id', $allUserProjectIds)
            ->whereIn('status', ['todo', 'in-progress'])
            ->get();
            
        $projectsNearingDeadline = Project::whereIn('id', $allUserProjectIds)
            ->where('end_date', '<=', now('Asia/Dhaka')->addDays(7))
            ->where('status', '!=', 'completed')
            ->count();
            
        // Get completed this week (created by user OR assigned to user OR in user's projects)
        $completedThisWeek = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', 'completed')
            ->where('updated_at', '>=', $weekStart)
            ->count();
            
        $completedLastWeek = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', 'completed')
            ->whereBetween('updated_at', [$weekStart->copy()->subWeek(), $weekStart])
            ->count();
            
        $weeklyProgress = $completedLastWeek > 0 
            ? (($completedThisWeek - $completedLastWeek) / $completedLastWeek) * 100 
            : ($completedThisWeek > 0 ? 100 : 0);
            
        // Calculate overall progress (created by user OR assigned to user OR in user's projects)
        $totalTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })->count();
        $completedTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })->where('status', 'completed')->count();
        $overallProgress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
        
        return [
            'tasks_due_today' => $tasksDueToday->count(),
            'tasks_overdue' => $tasksOverdue,
            'tasks_pending' => $tasksDueToday->where('status', '!=', 'completed')->count(),
            'active_projects' => $activeProjects->count(),
            'projects_nearing_deadline' => $projectsNearingDeadline,
            'completed_this_week' => $completedThisWeek,
            'weekly_progress' => round($weeklyProgress),
            'overall_progress' => round($overallProgress),
            'progress_color' => $overallProgress >= 70 ? 'success' : ($overallProgress >= 40 ? 'warning' : 'danger')
        ];
    }
    
    private function getRecentActivities($user, $limit = 5)
    {
        $activities = collect();
        
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        // Get recently completed tasks (created by user OR assigned to user OR in user's projects)
        $completedTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', 'completed')
            ->where('updated_at', '>=', now('Asia/Dhaka')->subDays(7))
            ->with('project')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($completedTasks as $task) {
            $activities->push([
                'type' => 'task_completed',
                'icon' => 'fas fa-check-circle',
                'icon_class' => 'completed',
                'title' => "Completed task: {$task->title}",
                'meta' => $task->project ? "Project: {$task->project->name}" : 'Personal Task',
                'time' => $task->updated_at->diffForHumans(),
                'date' => $task->updated_at
            ]);
        }
        
        // Get recently started projects (where user is member OR creator)
        $startedProjects = Project::whereIn('id', $allUserProjectIds)
            ->where('status', 'in-progress')
            ->where('updated_at', '>=', now('Asia/Dhaka')->subDays(7))
            ->orderBy('updated_at', 'desc')
            ->take(2)
            ->get();
            
        foreach ($startedProjects as $project) {
            $activities->push([
                'type' => 'project_started',
                'icon' => 'fas fa-play',
                'icon_class' => 'started',
                'title' => "Started project: {$project->name}",
                'meta' => "Priority: " . ucfirst($project->priority),
                'time' => $project->updated_at->diffForHumans(),
                'date' => $project->updated_at
            ]);
        }
        
        // Get recent project memberships (user added to projects)
        $recentProjectMemberships = \App\Models\ProjectMember::where('user_id', $user->id)
            ->where('created_at', '>=', now('Asia/Dhaka')->subDays(7))
            ->with('project')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($recentProjectMemberships as $membership) {
            $activities->push([
                'type' => 'project_joined',
                'icon' => 'fas fa-user-plus',
                'icon_class' => 'added',
                'title' => "Added to project: {$membership->project->name}",
                'meta' => "Role: {$membership->role}",
                'time' => $membership->created_at->diffForHumans(),
                'date' => $membership->created_at
            ]);
        }
        
        // Get recent group tasks (tasks where user is in group_members or assigned_to)
        $recentGroupTasks = Task::where(function($query) use ($user) {
                $query->whereJsonContains('group_members', ['email' => $user->email])
                      ->orWhereJsonContains('group_members', ['name' => $user->name])
                      ->orWhere('assigned_to', $user->name)
                      ->orWhere('assigned_to', $user->email);
            })
            ->where('user_id', '!=', $user->id) // Exclude tasks created by the user themselves
            ->where('created_at', '>=', now('Asia/Dhaka')->subDays(7))
            ->with('project', 'user')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            
        foreach ($recentGroupTasks as $task) {
            $isGroupTask = $task->group_members && count($task->group_members) > 0;
            $assignedBy = $task->user ? $task->user->name : 'Unknown';
            
            $activities->push([
                'type' => 'task_assigned',
                'icon' => 'fas fa-tasks',
                'icon_class' => 'assigned',
                'title' => $isGroupTask ? "Added to group task: {$task->title}" : "Assigned task: {$task->title}",
                'meta' => "By: {$assignedBy}" . ($task->project ? " • Project: {$task->project->name}" : ''),
                'time' => $task->created_at->diffForHumans(),
                'date' => $task->created_at
            ]);
        }
        
        return $activities->sortByDesc('date')->take($limit)->values();
    }
    
    private function getUpcomingDeadlines($user, $limit = 5)
    {
        $deadlines = collect();
        
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        // Get task deadlines (created by user OR assigned to user OR in user's projects)
        $taskDeadlines = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', '!=', 'completed')
            ->whereNotNull('due_date')
            ->where('due_date', '>=', now('Asia/Dhaka'))
            ->with('project')
            ->orderBy('due_date', 'asc')
            ->take(3)
            ->get();
            
        foreach ($taskDeadlines as $task) {
            $daysUntil = now('Asia/Dhaka')->diffInDays($task->due_date, false);
            $urgency = $daysUntil <= 1 ? 'urgent' : ($daysUntil <= 3 ? 'warning' : 'normal');
            
            $deadlines->push([
                'type' => 'task',
                'title' => $task->title,
                'project' => $task->project ? $task->project->name : 'Personal Task',
                'due_date' => $task->due_date,
                'urgency' => $urgency,
                'days_until' => $daysUntil,
                'time' => $task->due_date->format('H:i'),
                'day' => $task->due_date->format('M d'),
                'priority' => $task->priority
            ]);
        }
        
        // Get project deadlines (only projects user is member of OR creator)
        $projectDeadlines = Project::whereIn('id', $allUserProjectIds)
            ->where('status', '!=', 'completed')
            ->whereNotNull('end_date')
            ->where('end_date', '>=', now('Asia/Dhaka'))
            ->orderBy('end_date', 'asc')
            ->take(2)
            ->get();
            
        foreach ($projectDeadlines as $project) {
            $daysUntil = now('Asia/Dhaka')->diffInDays($project->end_date, false);
            $urgency = $daysUntil <= 2 ? 'urgent' : ($daysUntil <= 7 ? 'warning' : 'normal');
            
            $deadlines->push([
                'type' => 'project',
                'title' => $project->name,
                'project' => 'Project Deadline',
                'due_date' => $project->end_date,
                'urgency' => $urgency,
                'days_until' => $daysUntil,
                'time' => '23:59',
                'day' => $project->end_date->format('M d'),
                'priority' => $project->priority
            ]);
        }
        
        return $deadlines->sortBy('due_date')->take($limit)->values();
    }
    
    private function getProjectProgress($user, $limit = 3)
    {
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        return Project::whereIn('id', $allUserProjectIds)
            ->whereIn('status', ['todo', 'in-progress'])
            ->with('tasks')
            ->orderBy('end_date', 'asc')
            ->take($limit)
            ->get()
            ->map(function ($project) {
                $totalTasks = $project->tasks->count();
                $completedTasks = $project->tasks->where('status', 'completed')->count();
                $progress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'progress' => round($progress),
                    'completed_tasks' => $completedTasks,
                    'total_tasks' => $totalTasks,
                    'deadline' => $project->end_date ? $project->end_date->format('M d, Y') : 'No deadline',
                    'is_urgent' => $project->end_date && $project->end_date->diffInDays(now('Asia/Dhaka'), false) <= 7,
                    'priority' => $project->priority,
                    'status' => $project->status
                ];
            });
    }
    
    private function getTasksByStatus($user)
    {
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        // Get tasks created by user OR assigned to user OR in user's projects
        $tasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->with('project')
            ->orderBy('due_date', 'asc')
            ->get();
            
        return [
            'todo' => $tasks->where('status', 'todo')->take(5),
            'in_progress' => $tasks->where('status', 'in-progress')->take(5),
            'completed' => $tasks->where('status', 'completed')->take(5)
        ];
    }
    
    private function getDetailedTasks($user, $limit = 10)
    {
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        return Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->with('project')
            ->orderByRaw("
                CASE 
                    WHEN status = 'completed' THEN 3
                    WHEN due_date < CURDATE() AND status != 'completed' THEN 0
                    WHEN due_date = CURDATE() THEN 1
                    ELSE 2
                END,
                CASE priority
                    WHEN 'high' THEN 0
                    WHEN 'medium' THEN 1
                    WHEN 'low' THEN 2
                END,
                due_date ASC
            ")
            ->take($limit)
            ->get()
            ->map(function ($task) {
                $isOverdue = $task->due_date && $task->due_date->isPast() && $task->status !== 'completed';
                $isDueToday = $task->due_date && $task->due_date->isToday();
                
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'project' => $task->project ? $task->project->name : 'Personal Task',
                    'due_date' => $task->due_date,
                    'start_date' => $task->start_date ?? ($task->due_date ? $task->due_date->subDays(1) : $task->created_at),
                    'formatted_due_date' => $task->due_date ? $task->due_date->format('M d, Y') : 'No deadline',
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'assigned_to' => $task->assigned_to,
                    'is_overdue' => $isOverdue,
                    'is_due_today' => $isDueToday,
                    'urgency_class' => $isOverdue ? 'overdue' : ($isDueToday ? 'urgent' : ''),
                    'time_until_due' => $task->due_date ? now('Asia/Dhaka')->diffForHumans($task->due_date, true) : null
                ];
            });
    }
    
    private function getProjectsForDashboard($user, $limit = 6)
    {
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
            
        return Project::whereIn('id', $allUserProjectIds)
            ->with(['tasks', 'members'])
            ->orderByRaw("
                CASE status
                    WHEN 'in-progress' THEN 0
                    WHEN 'todo' THEN 1
                    WHEN 'completed' THEN 2
                END,
                end_date ASC
            ")
            ->take($limit)
            ->get()
            ->map(function ($project) {
                $totalTasks = $project->tasks->count();
                $completedTasks = $project->tasks->where('status', 'completed')->count();
                $progress = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
                
                $isNearDeadline = $project->end_date && 
                    $project->end_date->diffInDays(now('Asia/Dhaka'), false) <= 7 && 
                    $project->status !== 'completed';
                
                return [
                    'id' => $project->id,
                    'name' => $project->name,
                    'description' => $project->description,
                    'status' => $project->status,
                    'priority' => $project->priority,
                    'type' => $project->type,
                    'progress' => round($progress),
                    'completed_tasks' => $completedTasks,
                    'total_tasks' => $totalTasks,
                    'team_size' => $project->members->count(),
                    'deadline' => $project->end_date ? $project->end_date->format('M d, Y') : 'No deadline',
                    'days_until_deadline' => $project->end_date ? now('Asia/Dhaka')->diffInDays($project->end_date, false) : null,
                    'is_near_deadline' => $isNearDeadline,
                    'formatted_progress' => "{$completedTasks}/{$totalTasks} tasks"
                ];
            });
    }
    
    private function getCalendarData($currentDate)
    {
        $currentMonth = $currentDate->format('F');
        $currentYear = $currentDate->year;
        $currentDay = $currentDate->day;
        
        $firstDayOfMonth = $currentDate->copy()->startOfMonth();
        $lastDayOfMonth = $currentDate->copy()->endOfMonth();
        $daysInMonth = $lastDayOfMonth->day;
        $startingDayOfWeek = $firstDayOfMonth->dayOfWeek;
        
        $prevMonth = $firstDayOfMonth->copy()->subMonth();
        $daysInPrevMonth = $prevMonth->endOfMonth()->day;
        
        $calendarDays = [];
        
        // Previous month days
        for ($i = $startingDayOfWeek - 1; $i >= 0; $i--) {
            $calendarDays[] = [
                'day' => $daysInPrevMonth - $i,
                'isCurrentMonth' => false,
                'isToday' => false
            ];
        }
        
        // Current month days
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $calendarDays[] = [
                'day' => $day,
                'isCurrentMonth' => true,
                'isToday' => $day === $currentDay
            ];
        }
        
        // Next month days
        $totalDays = count($calendarDays);
        $remainingDays = 42 - $totalDays;
        for ($day = 1; $day <= $remainingDays; $day++) {
            $calendarDays[] = [
                'day' => $day,
                'isCurrentMonth' => false,
                'isToday' => false
            ];
        }
        
        return [
            'month' => $currentMonth,
            'year' => $currentYear,
            'days' => $calendarDays
        ];
    }
    
    private function getTimelineData($user)
    {
        // Get project IDs where user is a member OR creator
        $memberProjectIds = \App\Models\ProjectMember::where('user_id', $user->id)
            ->pluck('project_id')
            ->toArray();
            
        $createdProjectIds = Project::where('user_id', $user->id)
            ->pluck('id')
            ->toArray();
            
        $allUserProjectIds = array_unique(array_merge($memberProjectIds, $createdProjectIds));
        
        $timeline = collect();
        
        // Get urgent deadlines (next 24 hours)
        $urgentDeadlines = collect();
        
        $urgentTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', '!=', 'completed')
            ->whereDate('due_date', '<=', now('Asia/Dhaka')->addDay())
            ->whereDate('due_date', '>=', now('Asia/Dhaka'))
            ->with('project')
            ->orderBy('due_date', 'asc')
            ->get();
            
        foreach ($urgentTasks as $task) {
            $urgentDeadlines->push([
                'type' => 'task',
                'urgency' => 'urgent',
                'time' => $task->due_date->format('H:i'),
                'date' => $task->due_date->format('M d'),
                'title' => $task->title,
                'project' => $task->project ? $task->project->name : 'Personal Task',
                'description' => $task->description,
                'priority' => $task->priority
            ]);
        }
        
        // Get this week's deadlines (excluding urgent ones)
        $weekDeadlines = collect();
        
        $weekTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', '!=', 'completed')
            ->whereBetween('due_date', [now('Asia/Dhaka')->addDay(), now('Asia/Dhaka')->endOfWeek()])
            ->with('project')
            ->orderBy('due_date', 'asc')
            ->get();
            
        foreach ($weekTasks as $task) {
            $daysUntil = now('Asia/Dhaka')->diffInDays($task->due_date, false);
            $urgency = $daysUntil <= 3 ? 'warning' : 'normal';
            
            $weekDeadlines->push([
                'type' => 'task',
                'urgency' => $urgency,
                'time' => $task->due_date->format('H:i'),
                'date' => $task->due_date->format('M d'),
                'title' => $task->title,
                'project' => $task->project ? $task->project->name : 'Personal Task',
                'description' => $task->description,
                'priority' => $task->priority
            ]);
        }
        
        // Get this month's deadlines (excluding urgent and week ones)
        $monthDeadlines = collect();
        
        $monthTasks = Task::where(function($query) use ($user, $allUserProjectIds) {
                $query->where('user_id', $user->id) // Tasks created by user
                      ->orWhere('assigned_to', $user->name) // Tasks assigned to user by name
                      ->orWhere('assigned_to', $user->email) // Tasks assigned to user by email
                      ->orWhereIn('project_id', $allUserProjectIds); // Tasks in user's projects
            })
            ->where('status', '!=', 'completed')
            ->whereBetween('due_date', [now('Asia/Dhaka')->addWeek(), now('Asia/Dhaka')->endOfMonth()])
            ->with('project')
            ->orderBy('due_date', 'asc')
            ->get();
            
        foreach ($monthTasks as $task) {
            $daysUntil = now('Asia/Dhaka')->diffInDays($task->due_date, false);
            $urgency = $daysUntil <= 7 ? 'warning' : 'normal';
            
            $monthDeadlines->push([
                'type' => 'task',
                'urgency' => $urgency,
                'time' => $task->due_date->format('H:i'),
                'date' => $task->due_date->format('M d'),
                'title' => $task->title,
                'project' => $task->project ? $task->project->name : 'Personal Task',
                'description' => $task->description,
                'priority' => $task->priority
            ]);
        }
        
        // Add project deadlines for month view (projects user is member of OR creator)
        $monthProjects = Project::whereIn('id', $allUserProjectIds)
            ->where('status', '!=', 'completed')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now('Asia/Dhaka')->addWeek(), now('Asia/Dhaka')->endOfMonth()])
            ->orderBy('end_date', 'asc')
            ->get();
            
        foreach ($monthProjects as $project) {
            $daysUntil = now('Asia/Dhaka')->diffInDays($project->end_date, false);
            $urgency = $daysUntil <= 7 ? 'warning' : 'normal';
            
            $monthDeadlines->push([
                'type' => 'project',
                'urgency' => $urgency,
                'time' => '23:59',
                'date' => $project->end_date->format('M d'),
                'title' => $project->name,
                'project' => 'Project Deadline',
                'description' => $project->description,
                'priority' => $project->priority ?? 'medium'
            ]);
        }
        
        return [
            'urgent' => $urgentDeadlines,
            'week' => $weekDeadlines,
            'month' => $monthDeadlines->sortBy('date'),
            'counts' => [
                'urgent' => $urgentDeadlines->count(),
                'week' => $weekDeadlines->count(),
                'month' => $monthDeadlines->count()
            ]
        ];
    }
}
