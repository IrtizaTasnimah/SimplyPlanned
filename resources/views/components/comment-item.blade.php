@props(['comment'])

@php
    $showReply = request()->get('reply') == $comment->id;
    $showEdit = request()->get('edit') == $comment->id;
@endphp

<div class="comment-item depth-{{ $comment->depth ?? 0 }}" data-comment-id="{{ $comment->id }}">
    <div class="comment-content">
        <div class="comment-header">
            <div class="comment-author">
                <div class="author-avatar">
                    @if($comment->user && $comment->user->name)
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </div>
                <div class="author-info">
                    <span class="author-name">{{ $comment->user->name ?? 'Unknown User' }}</span>
                    <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                    @if($comment->is_edited)
                        <span class="edited-indicator" title="Last edited {{ $comment->edited_at?->diffForHumans() }}">
                            <i class="fas fa-edit"></i> edited
                        </span>
                    @endif
                    @if(($comment->depth ?? 0) > 0)
                        <span class="depth-indicator" title="Reply level {{ $comment->depth }}">
                            <i class="fas fa-reply"></i> Level {{ $comment->depth }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="comment-actions">
                @if(auth()->check())
                    @if($comment->canHaveReplies())
                        @if($showReply)
                            <a href="{{ request()->fullUrlWithQuery(['reply' => null]) }}" class="comment-action-btn reply-btn" title="Cancel Reply">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        @else
                            <a href="{{ request()->fullUrlWithQuery(['reply' => $comment->id, 'edit' => null]) }}#comment-{{ $comment->id }}" class="comment-action-btn reply-btn" title="Reply">
                                <i class="fas fa-reply"></i> Reply
                            </a>
                        @endif
                    @else
                        <span class="max-depth-info" title="Maximum reply depth reached">
                            <i class="fas fa-info-circle"></i> Max depth
                        </span>
                    @endif
                    @if(auth()->id() === $comment->user_id)
                        @if($showEdit)
                            <a href="{{ request()->fullUrlWithQuery(['edit' => null]) }}" class="comment-action-btn edit-btn" title="Cancel Edit">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        @else
                            <a href="{{ request()->fullUrlWithQuery(['edit' => $comment->id, 'reply' => null]) }}#comment-{{ $comment->id }}" class="comment-action-btn edit-btn" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @endif
                        <form method="POST" action="/comments/{{ $comment->id }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this comment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="comment-action-btn delete-btn" title="Delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    @endif
                @else
                    <span class="login-prompt" style="font-size: 12px; color: #666;">
                        <a href="{{ route('login') }}" style="color: #8294C4;">Login</a> to reply
                    </span>
                @endif
            </div>
        </div>
        
        @if($showEdit)
            <!-- Edit form -->
            <div class="edit-comment-form">
                <form method="POST" action="/comments/{{ $comment->id }}">
                    @csrf
                    @method('PUT')
                    <textarea name="content" class="comment-textarea" rows="3" required>{{ $comment->content }}</textarea>
                    <div class="comment-actions">
                        <a href="{{ request()->fullUrlWithQuery(['edit' => null]) }}" class="btn btn-secondary btn-sm">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </div>
                </form>
            </div>
        @else
            <div class="comment-text" id="comment-{{ $comment->id }}">
                {!! nl2br(e($comment->content)) !!}
            </div>
        @endif
    </div>
    
    <!-- Reply form -->
    @if($comment->canHaveReplies() && $showReply)
        <div class="reply-form-container">
            <div style="background: white; padding: 15px; border-radius: 8px; border: 1px solid #ccc;">
                <h5 style="margin: 0 0 10px 0; color: #333;">Write a Reply</h5>
                <form method="POST" action="/comments">
                    @csrf
                    <input type="hidden" name="commentable_type" value="{{ $comment->commentable_type }}">
                    <input type="hidden" name="commentable_id" value="{{ $comment->commentable_id }}">
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    
                    <div style="margin-bottom: 15px;">
                        <textarea 
                            name="content" 
                            placeholder="Type your reply here..." 
                            rows="4" 
                            required 
                            style="width: 100%; padding: 12px; border: 2px solid #007bff; border-radius: 6px; font-family: Arial, sans-serif; font-size: 16px; resize: vertical; background: #ffffff; box-sizing: border-box; display: block; min-height: 100px; color: #333;"></textarea>
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="{{ request()->fullUrlWithQuery(['reply' => null]) }}" style="padding: 8px 16px; background: #6c757d; color: white; border: none; border-radius: 4px; text-decoration: none; display: inline-block;">Cancel</a>
                        <button type="submit" style="padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fas fa-paper-plane"></i> Reply
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    
    <!-- Child comments (replies) -->
    @if($comment->children && $comment->children->count() > 0)
        <div class="comment-replies">
            @foreach($comment->children as $reply)
                @include('components.comment-item', ['comment' => $reply])
            @endforeach
        </div>
    @endif
</div>

<style>
    .comment-item .author-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8294C4, #ACB1D6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 600;
        margin-right: 12px;
        box-shadow: 0 2px 8px rgba(130, 148, 196, 0.3);
    }

    .comment-item .author-info {
        flex: 1;
    }

    .comment-item .author-name {
        font-weight: 600;
        color: #333;
        margin-right: 10px;
    }

    .comment-item .comment-date {
        font-size: 12px;
        color: #666;
        margin-right: 10px;
    }

    .comment-item .edited-indicator {
        font-size: 11px;
        color: #8294C4;
        background: rgba(130, 148, 196, 0.1);
        padding: 2px 6px;
        border-radius: 10px;
        margin-right: 8px;
    }

    .comment-item .depth-indicator {
        font-size: 11px;
        color: #ACB1D6;
        background: rgba(172, 177, 214, 0.1);
        padding: 2px 6px;
        border-radius: 10px;
    }

    .comment-item .comment-actions {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .comment-action-btn {
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        padding: 6px 8px;
        border-radius: 6px;
        font-size: 12px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }

    .comment-action-btn:hover {
        background: rgba(130, 148, 196, 0.1);
        color: #8294C4;
        text-decoration: none;
    }

    .comment-action-btn.reply-btn:hover {
        background: rgba(76, 175, 80, 0.1);
        color: #4CAF50;
    }

    .comment-action-btn.edit-btn:hover {
        background: rgba(255, 193, 7, 0.1);
        color: #FFC107;
    }

    .comment-action-btn.delete-btn:hover {
        background: rgba(255, 107, 107, 0.1);
        color: #FF6B6B;
    }

    .max-depth-info {
        font-size: 11px;
        color: #FF6B6B;
        background: rgba(255, 107, 107, 0.1);
        padding: 4px 8px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .comment-text {
        margin: 12px 0;
        line-height: 1.6;
        color: #333;
    }

    .edit-comment-form {
        margin: 12px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .edit-comment-form .comment-textarea {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 12px;
        font-family: inherit;
        font-size: 14px;
        resize: vertical;
        min-height: 80px;
        box-sizing: border-box;
    }

    .edit-comment-form .comment-actions {
        margin-top: 10px;
    }

    .reply-form-container {
        margin: 15px 0;
        padding: 20px;
        background: rgba(130, 148, 196, 0.05);
        border-radius: 8px;
        border: 2px solid rgba(130, 148, 196, 0.3);
        position: relative;
        z-index: 50;
        clear: both;
    }

    .reply-form .comment-input-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .reply-form .comment-textarea,
    .reply-textarea {
        width: 100%;
        border: 2px solid #ddd;
        border-radius: 6px;
        padding: 12px;
        font-family: inherit;
        font-size: 14px;
        resize: vertical;
        min-height: 80px;
        background: #ffffff;
        cursor: text;
        user-select: text;
        pointer-events: auto;
        outline: none;
        box-sizing: border-box;
        position: relative;
        z-index: 100;
    }
    
    .reply-form .comment-textarea:focus,
    .reply-textarea:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        background: #ffffff;
    }

    .reply-form .comment-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .comment-replies {
        margin-top: 15px;
        position: relative;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .btn-primary {
        background: #8294C4;
        color: white;
    }

    .btn-primary:hover {
        background: #7085b8;
        text-decoration: none;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
        text-decoration: none;
    }

    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }

    /* Better responsive design for threaded comments */
    @media (max-width: 768px) {
        .comment-item.depth-1 { margin-left: 15px; }
        .comment-item.depth-2 { margin-left: 30px; }
        .comment-item.depth-3 { margin-left: 45px; }
        .comment-item.depth-4 { margin-left: 60px; }
        .comment-item.depth-5 { margin-left: 75px; }
        
        .comment-item .author-avatar {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }
    }
</style>
