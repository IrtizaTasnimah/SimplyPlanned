<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a new comment.
     */
    public function store(Request $request)
    {
        \Log::info('Comment store method called', [
            'request_data' => $request->all(),
            'user_id' => Auth::id(),
            'is_authenticated' => Auth::check()
        ]);

        // Check authentication
        if (!Auth::check()) {
            \Log::warning('Unauthenticated comment attempt');
            
            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }
            
            // For regular form submissions, redirect to login
            return redirect()->route('login')->with('error', 'Please login to comment.');
        }

        $request->validate([
            'content' => 'required|string|max:2000',
            'commentable_type' => 'required|string',
            'commentable_id' => 'required|integer',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        \Log::info('Validation passed', [
            'content_length' => strlen($request->content),
            'commentable_type' => $request->commentable_type,
            'commentable_id' => $request->commentable_id,
            'parent_id' => $request->parent_id
        ]);

        // Get the parent comment to determine depth
        $depth = 0;
        if ($request->parent_id) {
            $parentComment = Comment::find($request->parent_id);
            if ($parentComment) {
                $depth = $parentComment->depth + 1;
                \Log::info('Parent comment found', [
                    'parent_depth' => $parentComment->depth,
                    'new_depth' => $depth
                ]);
                
                // Check if we've reached max depth
                if ($depth > Comment::getMaxDepth()) {
                    \Log::warning('Maximum depth reached', [
                        'attempted_depth' => $depth,
                        'max_depth' => Comment::getMaxDepth()
                    ]);
                    
                    // Check if this is an AJAX request
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Maximum comment depth reached'
                        ], 422);
                    }
                    
                    // For regular form submissions, redirect back with error
                    return redirect()->back()->with('error', 'Maximum comment depth reached.');
                }
            } else {
                \Log::error('Parent comment not found', ['parent_id' => $request->parent_id]);
                
                // Check if this is an AJAX request
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Parent comment not found'
                    ], 404);
                }
                
                // For regular form submissions, redirect back with error
                return redirect()->back()->with('error', 'Parent comment not found.');
            }
        }

        try {
            \Log::info('Creating comment', [
                'content' => $request->content,
                'user_id' => Auth::id(),
                'commentable_type' => $request->commentable_type,
                'commentable_id' => $request->commentable_id,
                'parent_id' => $request->parent_id,
                'depth' => $depth
            ]);

            $comment = Comment::create([
                'content' => $request->content,
                'user_id' => Auth::id(),
                'commentable_type' => $request->commentable_type,
                'commentable_id' => $request->commentable_id,
                'parent_id' => $request->parent_id,
                'depth' => $depth,
            ]);

            // Load the comment with user relationship for response
            $comment->load('user');

            \Log::info('Comment created successfully', [
                'comment_id' => $comment->id,
                'depth' => $comment->depth,
                'parent_id' => $comment->parent_id
            ]);

            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'comment' => $comment,
                    'message' => $comment->parent_id ? 'Reply added successfully' : 'Comment added successfully'
                ]);
            }
            
            // For regular form submissions, redirect back with success message
            $message = $comment->parent_id ? 'Reply added successfully!' : 'Comment added successfully!';
            
            // Get the current URL without the form parameters
            $currentUrl = url()->previous();
            $cleanUrl = strtok($currentUrl, '?'); // Remove all query parameters
            
            return redirect($cleanUrl)->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Error creating comment', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating comment: ' . $e->getMessage()
                ], 500);
            }
            
            // For regular form submissions, redirect back with error
            return redirect()->back()->with('error', 'Error creating comment. Please try again.');
        }
    }

    /**
     * Update a comment.
     */
    public function update(Request $request, Comment $comment)
    {
        // Check if user owns the comment
        if ($comment->user_id !== Auth::id()) {
            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 403);
            }
            
            // For regular form submissions, redirect back with error
            return redirect()->back()->with('error', 'Unauthorized to edit this comment.');
        }

        $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update([
            'content' => $request->content,
        ]);

        $comment->markAsEdited();
        $comment->load('user');

        // Check if this is an AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'comment' => $comment,
                'message' => 'Comment updated successfully'
            ]);
        }
        
        // For regular form submissions, redirect back with success message
        // Get the current URL without the form parameters
        $currentUrl = url()->previous();
        $cleanUrl = strtok($currentUrl, '?'); // Remove all query parameters
        
        return redirect($cleanUrl)->with('success', 'Comment updated successfully!');
    }

    /**
     * Delete a comment.
     */
    public function destroy(Request $request, Comment $comment)
    {
        // Check if user owns the comment
        if ($comment->user_id !== Auth::id()) {
            // Check if this is an AJAX request
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Unauthorized'
                ], 403);
            }
            
            // For regular form submissions, redirect back with error
            return redirect()->back()->with('error', 'Unauthorized to delete this comment.');
        }

        // If comment has replies, just mark it as deleted instead of actual deletion
        if ($comment->hasReplies()) {
            $comment->update([
                'content' => '[This comment has been deleted]',
                'is_edited' => true,
                'edited_at' => now(),
            ]);
        } else {
            $comment->delete();
        }

        // Check if this is an AJAX request
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully'
            ]);
        }
        
        // For regular form submissions, redirect back with success message
        // Get the current URL without the form parameters
        $currentUrl = url()->previous();
        $cleanUrl = strtok($currentUrl, '?'); // Remove all query parameters
        
        return redirect($cleanUrl)->with('success', 'Comment deleted successfully!');
    }

    /**
     * Get comments for a specific commentable item.
     */
    public function getComments(Request $request)
    {
        \Log::info('Get comments method called', [
            'request_data' => $request->all()
        ]);

        $request->validate([
            'commentable_type' => 'required|string',
            'commentable_id' => 'required|integer',
        ]);

        try {
            // First, let's get all comments for debugging
            $allComments = Comment::where('commentable_type', $request->commentable_type)
                ->where('commentable_id', $request->commentable_id)
                ->with('user')
                ->get();
                
            \Log::info('All comments for this entity', [
                'count' => $allComments->count(),
                'comments' => $allComments->toArray()
            ]);
            
            // Now get threaded comments
            $comments = Comment::where('commentable_type', $request->commentable_type)
                ->where('commentable_id', $request->commentable_id)
                ->threaded()
                ->get();

            \Log::info('Threaded comments loaded', ['count' => $comments->count()]);

            return response()->json([
                'success' => true,
                'comments' => $comments,
                'debug' => [
                    'total_comments' => $allComments->count(),
                    'threaded_comments' => $comments->count()
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading comments', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading comments: ' . $e->getMessage()
            ], 500);
        }
    }
}
