@props(['commentableType', 'commentableId', 'comments' => []])

@php
    $showAddForm = request()->get('add_comment') == '1';
@endphp

<div class="comments-section" id="comments-section">
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success" style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger" style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="comments-header">
        <h3><i class="fas fa-comments"></i> Comments</h3>
        @if($showAddForm)
            <a href="{{ request()->fullUrlWithQuery(['add_comment' => null, 'reply' => null, 'edit' => null]) }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-times"></i> Cancel
            </a>
        @else
            <a href="{{ request()->fullUrlWithQuery(['add_comment' => '1', 'reply' => null, 'edit' => null]) }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Comment
            </a>
        @endif
    </div>

    <!-- Add Comment Form -->
    @if($showAddForm)
        <div class="comment-form-container">
            <form class="comment-form" method="POST" action="/comments">
                @csrf
                <input type="hidden" name="commentable_type" value="{{ $commentableType }}">
                <input type="hidden" name="commentable_id" value="{{ $commentableId }}">
                <input type="hidden" name="parent_id" value="">
                
                <div class="comment-input-group">
                    <textarea 
                        name="content" 
                        placeholder="Write your comment..." 
                        rows="3" 
                        required
                        class="comment-textarea"></textarea>
                    <div class="comment-actions">
                        <a href="{{ request()->fullUrlWithQuery(['add_comment' => null]) }}" class="btn btn-secondary btn-sm">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-paper-plane"></i> Post Comment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <!-- Comments List -->
    <div class="comments-list">        
        <div class="comments-container">
            @if(isset($comments) && $comments->count() > 0)
                @foreach($comments as $comment)
                    @include('components.comment-item', ['comment' => $comment])
                @endforeach
            @else
                <div class="no-comments">
                    <p style="text-align: center; color: #666; padding: 30px;">
                        <i class="fas fa-comments" style="font-size: 48px; margin-bottom: 15px; color: #ddd;"></i><br>
                        No comments yet. Be the first to comment!
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .comments-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .comments-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .comments-header h3 {
        margin: 0;
        color: #333;
        font-size: 20px;
    }

    .comments-header h3 i {
        color: #8294C4;
        margin-right: 8px;
    }

    .comment-form-container {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }

    .comment-textarea {
        width: 100% !important;
        border: 1px solid #ddd !important;
        border-radius: 6px !important;
        padding: 12px !important;
        font-family: inherit !important;
        font-size: 14px !important;
        resize: vertical !important;
        min-height: 80px !important;
        background: white !important;
        cursor: text !important;
        user-select: text !important;
        pointer-events: auto !important;
        position: relative !important;
        z-index: 10 !important;
        display: block !important;
        box-sizing: border-box !important;
    }

    .comment-textarea:focus {
        outline: none !important;
        border-color: #8294C4 !important;
        box-shadow: 0 0 0 2px rgba(130, 148, 196, 0.2) !important;
        background: white !important;
        pointer-events: auto !important;
    }

    .comment-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 10px;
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

    .comments-list {
        margin-top: 20px;
    }

    .no-comments {
        text-align: center;
        padding: 30px;
        color: #666;
    }

    .no-comments p {
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }

    /* Comment item styles */
    .comment-item {
        border-left: 4px solid #8294C4;
        padding: 15px;
        margin-bottom: 15px;
        background: #ffffff;
        border-radius: 0 12px 12px 0;
        position: relative;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .comment-item:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        transform: translateY(-1px);
    }

    /* Threaded comment styling */
    .comment-item.depth-1 {
        margin-left: 30px;
        border-left-color: #ACB1D6;
        background: #f8f9fb;
        border-left-width: 3px;
    }

    .comment-item.depth-2 {
        margin-left: 60px;
        border-left-color: #DBDFEA;
        background: #f5f6f9;
        border-left-width: 3px;
    }

    .comment-item.depth-3 {
        margin-left: 90px;
        border-left-color: #FFEAD2;
        background: #fefcf8;
        border-left-width: 2px;
    }

    .comment-item.depth-4 {
        margin-left: 120px;
        border-left-color: #ffd4a3;
        background: #fef9f0;
        border-left-width: 2px;
    }

    .comment-item.depth-5 {
        margin-left: 150px;
        border-left-color: #ffb366;
        background: #fef6ed;
        border-left-width: 2px;
    }

    .comment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .comment-author {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .comment-item.depth-1 { margin-left: 15px; }
        .comment-item.depth-2 { margin-left: 30px; }
        .comment-item.depth-3 { margin-left: 45px; }
        .comment-item.depth-4 { margin-left: 60px; }
        .comment-item.depth-5 { margin-left: 75px; }
        
        .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .comment-actions .btn {
            padding: 6px 10px;
        }
    }
</style>
