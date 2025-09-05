<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'priority',
        'type',
        'user_id',
        'started_at',
        'completed_at',
        'time_spent_seconds',
        'is_paused',
        'paused_at'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'paused_at' => 'datetime',
        'is_paused' => 'boolean',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        // Automatically set start_date to creation date when creating new projects
        static::creating(function (Project $project) {
            if (!$project->start_date) {
                $project->start_date = now(); // Use datetime object instead of string
            }
        });
    }

    /**
     * Get the user that owns the project.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tasks for the project.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    /**
     * Get the members for the project.
     */
    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'project_id');
    }

    /**
     * Get the files for the project.
     */
    public function files(): HasMany
    {
        return $this->hasMany(ProjectFile::class, 'project_id');
    }

    /**
     * Get formatted time spent on the project.
     */
    public function getFormattedTimeSpentAttribute()
    {
        $seconds = $this->time_spent_seconds;
        
        if (!$seconds) {
            return '0m';
        }
        
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        } elseif ($minutes > 0) {
            return $minutes . 'm';
        } else {
            return '< 1m';
        }
    }

    /**
     * Get detailed formatted time spent on the project.
     */
    public function getDetailedFormattedTimeSpentAttribute()
    {
        $seconds = $this->time_spent_seconds;
        
        if (!$seconds) {
            return 'No time tracked';
        }
        
        $minutes = floor($seconds / 60);
        $hours = floor($minutes / 60);
        $days = floor($hours / 24);
        
        $parts = [];
        
        if ($days > 0) {
            $parts[] = $days . ' day' . ($days != 1 ? 's' : '');
        }
        
        $remainingHours = $hours % 24;
        if ($remainingHours > 0) {
            $parts[] = $remainingHours . ' hour' . ($remainingHours != 1 ? 's' : '');
        }
        
        $remainingMinutes = $minutes % 60;
        if ($remainingMinutes > 0) {
            $parts[] = $remainingMinutes . ' minute' . ($remainingMinutes != 1 ? 's' : '');
        }
        
        $remainingSeconds = $seconds % 60;
        if ($remainingSeconds > 0 || empty($parts)) {
            $parts[] = $remainingSeconds . ' second' . ($remainingSeconds != 1 ? 's' : '');
        }
        
        return implode(', ', $parts);
    }

    /**
     * Get the comments for the project.
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * Get the threaded comments for the project.
     */
    public function threadedComments()
    {
        return $this->comments()->threaded();
    }

    /**
     * Get the user's role in this project.
     */
    public function getUserRole($user)
    {
        // If user is the project owner
        if ($this->user_id == $user->id) {
            return 'Project Owner';
        }
        
        // Check if user is a member and get their role
        $member = $this->members()
                      ->where(function($query) use ($user) {
                          $query->where('user_id', $user->id)
                                ->orWhere('email', $user->email);
                      })
                      ->first();
        
        if ($member) {
            return $member->role;
        }
        
        return 'Unknown';
    }
}
