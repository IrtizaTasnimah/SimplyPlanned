<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\ProjectMember;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        // Make sure user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Get current date for calculations
        $currentDate = now('Asia/Dhaka');
        
        // Get tasks that the user can access:
        // 1. Tasks created by the user
        // 2. Tasks assigned to the user
        // 3. Tasks from projects where the user is a member
        $tasks = Task::where(function($query) use ($user) {
                        // Tasks created by the user
                        $query->where('user_id', $user->id)
                              // Tasks assigned to the user by email or user ID
                              ->orWhere('assigned_to', $user->email)
                              ->orWhere('assigned_to', $user->name)
                              // Tasks from projects where user is a member
                              ->orWhereHas('project', function($projectQuery) use ($user) {
                                  $projectQuery->where('user_id', $user->id) // Projects owned by user
                                               ->orWhereHas('members', function($memberQuery) use ($user) {
                                                   $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                               ->orWhere('email', $user->email); // Also check by email
                                               });
                              });
                    })
                    ->whereNotNull('due_date')
                    ->with('project')
                    ->get();

        // Get projects that the user can access:
        // 1. Projects created by the user
        // 2. Projects where the user is a member
        $projects = Project::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Projects created by user
                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                  ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->where(function($query) {
                            $query->whereNotNull('start_date')
                                  ->orWhereNotNull('end_date');
                        })
                        ->get();

        $calendarEvents = [];

        // Add task events
        foreach ($tasks as $task) {
            $calendarEvents[] = [
                'id' => $task->id,
                'type' => 'task',
                'title' => $task->title,
                'description' => $task->description ?? '',
                'date' => $task->due_date->format('Y-m-d'),
                'priority' => $task->priority ?? 'medium',
                'status' => $task->status ?? 'to-do',
                'task_type' => $task->task_type ?? 'solo',
                'project_id' => $task->project_id,
                'project_name' => $task->project ? $task->project->name : null,
                'url' => route('tasks.show', $task->id)
            ];
        }

        // Add project events
        foreach ($projects as $project) {
            if ($project->start_date) {
                $calendarEvents[] = [
                    'id' => $project->id,
                    'type' => 'project-start',
                    'title' => $project->name . ' (Start)',
                    'description' => $project->description ?? '',
                    'date' => $project->start_date->format('Y-m-d'),
                    'priority' => $project->priority ?? 'medium',
                    'status' => $project->status ?? 'active',
                    'project_type' => $project->type ?? 'general',
                    'url' => route('projects.show', $project->id)
                ];
            }
            
            if ($project->end_date) {
                $calendarEvents[] = [
                    'id' => $project->id,
                    'type' => 'project-end',
                    'title' => $project->name . ' (Due)',
                    'description' => $project->description ?? '',
                    'date' => $project->end_date->format('Y-m-d'),
                    'priority' => $project->priority ?? 'medium',
                    'status' => $project->status ?? 'active',
                    'project_type' => $project->type ?? 'general',
                    'url' => route('projects.show', $project->id)
                ];
            }
        }

        // Sort events by date
        usort($calendarEvents, function($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        // Build calendar data for month view (keeping existing functionality)
        $currentMonth = $currentDate->format('F');
        $currentYear = $currentDate->year;
        $currentDay = $currentDate->day;
        
        $firstDayOfMonth = $currentDate->copy()->startOfMonth();
        $lastDayOfMonth = $currentDate->copy()->endOfMonth();
        
        $startDate = $firstDayOfMonth->copy()->startOfWeek();
        $endDate = $lastDayOfMonth->copy()->endOfWeek();
        
        $calendarDays = [];
        $currentDateLoop = $startDate->copy();
        
        while ($currentDateLoop <= $endDate) {
            $calendarDays[] = [
                'date' => $currentDateLoop->copy(),
                'isCurrentMonth' => $currentDateLoop->month === $currentDate->month,
                'isToday' => $currentDateLoop->isSameDay($currentDate),
                'events' => []
            ];
            $currentDateLoop->addDay();
        }
        
        $calendarData = [
            'month' => $currentMonth,
            'year' => $currentYear,
            'days' => $calendarDays
        ];

        return view('calendar', compact('user', 'calendarEvents', 'calendarData'));
    }

    public function getEvents(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user = auth()->user();
        $month = $request->get('month', now('Asia/Dhaka')->month);
        $year = $request->get('year', now('Asia/Dhaka')->year);

        $tasks = Task::where(function($query) use ($user) {
                        // Tasks created by the user
                        $query->where('user_id', $user->id)
                              // Tasks assigned to the user by email or user ID
                              ->orWhere('assigned_to', $user->email)
                              ->orWhere('assigned_to', $user->name)
                              // Tasks from projects where user is a member
                              ->orWhereHas('project', function($projectQuery) use ($user) {
                                  $projectQuery->where('user_id', $user->id) // Projects owned by user
                                               ->orWhereHas('members', function($memberQuery) use ($user) {
                                                   $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                               ->orWhere('email', $user->email); // Also check by email
                                               });
                              });
                    })
                    ->whereNotNull('due_date')
                    ->whereYear('due_date', $year)
                    ->whereMonth('due_date', $month)
                    ->with('project')
                    ->get();

        $projects = Project::where(function($query) use ($user) {
                            $query->where('user_id', $user->id) // Projects created by user
                                  ->orWhereHas('members', function($memberQuery) use ($user) {
                                      $memberQuery->where('user_id', $user->id) // Projects where user is a member
                                                  ->orWhere('email', $user->email); // Also check by email
                                  });
                        })
                        ->whereNotNull('end_date')
                        ->whereYear('end_date', $year)
                        ->whereMonth('end_date', $month)
                        ->get();

        $events = [];

        foreach ($tasks as $task) {
            $events[] = [
                'type' => 'task',
                'title' => $task->title,
                'date' => $task->due_date,
                'priority' => $task->priority,
                'project' => $task->project ? $task->project->name : null
            ];
        }

        foreach ($projects as $project) {
            $events[] = [
                'type' => 'project',
                'title' => $project->name . ' (Due)',
                'date' => $project->end_date,
                'priority' => $project->priority
            ];
        }

        return response()->json(['events' => $events]);
    }
}
