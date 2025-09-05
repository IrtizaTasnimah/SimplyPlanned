<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Task;

class SubtaskReopenPreventionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_cannot_reopen_completed_subtask()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a task with subtasks
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $user->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Subtask 1',
                    'status' => 'completed',
                    'assigned_to' => $user->name,
                    'completed_at' => now()->toISOString(),
                    'completed_by' => $user->name,
                    'completed_by_id' => $user->id,
                ],
                [
                    'name' => 'Subtask 2',
                    'status' => 'todo',
                    'assigned_to' => $user->name,
                ]
            ]
        ]);

        // Act as the user
        $this->actingAs($user);

        // Try to change completed subtask from 'completed' to 'todo'
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'todo'
        ]);

        // Assert that the request is rejected
        $response->assertStatus(422)
                ->assertJson([
                    'error' => 'Cannot reopen a completed subtask',
                    'message' => 'Completed subtasks cannot be changed back to todo or in-progress status'
                ]);

        // Verify the subtask status hasn't changed
        $task->refresh();
        $this->assertEquals('completed', $task->subtasks[0]['status']);
    }

    public function test_cannot_reopen_completed_subtask_to_in_progress()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a task with a completed subtask
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $user->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Subtask 1',
                    'status' => 'completed',
                    'assigned_to' => $user->name,
                    'completed_at' => now()->toISOString(),
                    'completed_by' => $user->name,
                    'completed_by_id' => $user->id,
                ]
            ]
        ]);

        // Act as the user
        $this->actingAs($user);

        // Try to change completed subtask from 'completed' to 'in-progress'
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'in-progress'
        ]);

        // Assert that the request is rejected
        $response->assertStatus(422)
                ->assertJson([
                    'error' => 'Cannot reopen a completed subtask'
                ]);

        // Verify the subtask status hasn't changed
        $task->refresh();
        $this->assertEquals('completed', $task->subtasks[0]['status']);
    }

    public function test_can_still_complete_non_completed_subtasks()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a task with a non-completed subtask
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $user->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Subtask 1',
                    'status' => 'todo',
                    'assigned_to' => $user->name,
                ]
            ]
        ]);

        // Act as the user
        $this->actingAs($user);

        // Try to complete the subtask
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'completed'
        ]);

        // Assert that the request is successful
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'message' => 'Subtask status updated successfully'
                ]);

        // Verify the subtask status has changed
        $task->refresh();
        $this->assertEquals('completed', $task->subtasks[0]['status']);
        $this->assertNotNull($task->subtasks[0]['completed_at']);
    }

    public function test_can_change_between_todo_and_in_progress()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a task with a todo subtask
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $user->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Subtask 1',
                    'status' => 'todo',
                    'assigned_to' => $user->name,
                ]
            ]
        ]);

        // Act as the user
        $this->actingAs($user);

        // Change from todo to in-progress
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'in-progress'
        ]);

        $response->assertStatus(200);
        $task->refresh();
        $this->assertEquals('in-progress', $task->subtasks[0]['status']);

        // Change from in-progress back to todo
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'todo'
        ]);

        $response->assertStatus(200);
        $task->refresh();
        $this->assertEquals('todo', $task->subtasks[0]['status']);
    }

    public function test_cannot_update_subtask_assigned_to_someone_else()
    {
        // Create two users
        $taskCreator = User::factory()->create(['name' => 'Task Creator']);
        $otherUser = User::factory()->create(['name' => 'Other User']);
        
        // Create a task with subtask assigned to other user
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $taskCreator->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Subtask assigned to other',
                    'status' => 'todo',
                    'assigned_to' => $otherUser->name,
                ]
            ]
        ]);

        // Act as the task creator (who should NOT be able to update subtask assigned to someone else)
        $this->actingAs($taskCreator);

        // Try to update the subtask
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'completed'
        ]);

        // Should be forbidden
        $response->assertStatus(403)
                ->assertJson([
                    'error' => 'You can only update subtasks assigned to you'
                ]);

        // Verify the subtask status hasn't changed
        $task->refresh();
        $this->assertEquals('todo', $task->subtasks[0]['status']);
    }

    public function test_task_creator_can_update_unassigned_subtasks()
    {
        // Create a user
        $user = User::factory()->create();
        
        // Create a task with unassigned subtask
        $task = Task::create([
            'title' => 'Test Task',
            'description' => 'Test Description',
            'user_id' => $user->id,
            'task_type' => 'solo',
            'status' => 'in-progress',
            'due_date' => now()->addDays(7),
            'priority' => 'medium',
            'subtasks' => [
                [
                    'name' => 'Unassigned Subtask',
                    'status' => 'todo',
                    'assigned_to' => '', // No assignment
                ]
            ]
        ]);

        // Act as the task creator
        $this->actingAs($user);

        // Should be able to update unassigned subtask
        $response = $this->patchJson("/tasks/{$task->id}/subtask/status", [
            'subtask_index' => 0,
            'status' => 'completed'
        ]);

        $response->assertStatus(200);
        $task->refresh();
        $this->assertEquals('completed', $task->subtasks[0]['status']);
    }
}
