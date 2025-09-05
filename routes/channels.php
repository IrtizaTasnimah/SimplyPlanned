<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private user channel for personal notifications
Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// Task channel - accessible by task members
Broadcast::channel('task.{taskId}', function ($user, $taskId) {
    $task = \App\Models\Task::find($taskId);
    
    if (!$task) {
        return false;
    }
    
    // Check if user created the task
    if ($task->user_id == $user->id) {
        return true;
    }
    
    // Check if user is in group members (for group tasks)
    if ($task->task_type === 'group' && is_array($task->group_members)) {
        foreach ($task->group_members as $member) {
            if ((isset($member['user_id']) && $member['user_id'] == $user->id) ||
                (isset($member['email']) && $member['email'] === $user->email)) {
                return true;
            }
        }
    }
    
    // Check if user is a project member (for project tasks)
    if ($task->project_id && $task->project) {
        foreach ($task->project->members as $member) {
            if (($member->email === $user->email) || 
                ($member->user_id && $member->user_id == $user->id)) {
                return true;
            }
        }
    }
    
    return false;
});
