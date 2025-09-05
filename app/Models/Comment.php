<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'user_id',
        'commentable_type',
        'commentable_id',
        'parent_id',
        'depth',
        'is_edited',
        'edited_at',
    ];

    protected $casts = [
        'is_edited' => 'boolean',
        'edited_at' => 'datetime',
        'depth' => 'integer',
    ];

    protected $attributes = [
        'depth' => 0,
        'is_edited' => false,
    ];

    /**
     * Get the user who made the comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the commentable entity (project, task, etc.).
     */
    public function commentable()
    {
        return $this->morphTo();
    }

    /**
     * Get the parent comment (for threading).
     */
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Get all child comments (replies) with their children.
     */
    public function children()
    {
        return $this->hasMany(Comment::class, 'parent_id')->with(['children', 'user'])->orderBy('created_at', 'asc');
    }

    /**
     * Get all descendants (children and their children, etc.).
     */
    public function descendants()
    {
        return $this->children();
    }

    /**
     * Scope to get only root comments (no parent).
     */
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope to get comments with their threaded structure.
     */
    public function scopeThreaded($query)
    {
        return $query->roots()
            ->with(['children', 'user'])
            ->orderBy('created_at', 'desc');
    }

    /**
     * Check if this comment has replies.
     */
    public function hasReplies()
    {
        return $this->children()->count() > 0;
    }

    /**
     * Get the maximum allowed depth for threading.
     */
    public static function getMaxDepth()
    {
        return 5; // Limit nesting to 5 levels
    }

    /**
     * Check if this comment can have replies (not at max depth).
     */
    public function canHaveReplies()
    {
        $currentDepth = $this->depth ?? 0;
        $maxDepth = static::getMaxDepth();
        return $currentDepth < $maxDepth;
    }

    /**
     * Mark comment as edited.
     */
    public function markAsEdited()
    {
        $this->update([
            'is_edited' => true,
            'edited_at' => now(),
        ]);
    }
}
