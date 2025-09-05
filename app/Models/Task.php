<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'assigned_to',
        'user_id',
        'task_type',
        'group_members',
        'subtasks',
        'attachments',
        'activity_logs',
        'started_at',
        'completed_at',
        'time_spent_seconds',
        'is_paused',
        'paused_at'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'group_members' => 'array',
        'subtasks' => 'array',
        'attachments' => 'array',
        'activity_logs' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'paused_at' => 'datetime',
        'is_paused' => 'boolean',
    ];

    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the project that owns the task.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Check if a user can edit this task.
     */
    public function canBeEditedBy($user)
    {
        // For solo tasks, only the creator can edit
        if ($this->task_type === 'solo') {
            return $this->user_id === $user->id;
        }
        
        // For group tasks, check if user is a Team Leader ONLY
        if ($this->task_type === 'group') {
            // First check if it's a project task and user is Team Leader in the project
            if ($this->project_id) {
                $project = $this->project;
                if ($project) {
                    foreach ($project->members as $member) {
                        if (($member->email === $user->email || ($member->user_id && $member->user_id == $user->id))) {
                            // Only allow Team Leaders to edit group tasks
                            $role = strtolower(str_replace(' ', '_', $member->role ?? ''));
                            if ($role === 'team_leader') {
                                return true;
                            }
                        }
                    }
                }
            }
            
            // For standalone group tasks, check if user is Team Leader in task's group_members
            if (is_array($this->group_members)) {
                foreach ($this->group_members as $member) {
                    $isUser = false;
                    
                    // Check if this member is the current user by user_id
                    if (isset($member['user_id']) && $member['user_id'] == $user->id) {
                        $isUser = true;
                    }
                    // Also check by email if user_id not available
                    if (isset($member['email']) && $member['email'] === $user->email) {
                        $isUser = true;
                    }
                    
                    if ($isUser && isset($member['role'])) {
                        // Normalize role format to handle different variations
                        $role = strtolower(str_replace(' ', '_', $member['role']));
                        // Only Team Leaders can edit
                        if ($role === 'team_leader') {
                            return true;
                        }
                    }
                }
            }
            
            // REMOVED: Task creator override for group tasks
            // For group tasks, only Team Leaders should be able to edit, regardless of who created it
        }
        
        return false;
    }

    /**
     * Get formatted time spent for display
     */
    public function getFormattedTimeSpentAttribute()
    {
        if (!$this->time_spent_seconds) {
            return '0m';
        }
        
        $hours = floor($this->time_spent_seconds / 3600);
        $minutes = floor(($this->time_spent_seconds % 3600) / 60);
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        } elseif ($minutes > 0) {
            return $minutes . 'm';
        } else {
            return '< 1m';
        }
    }

    /**
     * Get all comments for the task.
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get threaded comments (only parent comments with their children).
     */
    public function threadedComments()
    {
        return $this->comments()
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->with('user')->orderBy('created_at', 'asc');
            }, 'user'])
            ->orderBy('created_at', 'desc');
    }
}
