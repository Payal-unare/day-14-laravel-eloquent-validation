<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\Subtask;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubtaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_subtask_can_be_created_successfully(): void
    {
        $task = Task::factory()->create();

        $response = $this->postJson('/api/subtasks', [
            'task_id' => $task->id,
            'title' => 'Create Homepage',
            'description' => 'Build the website homepage',
            'status' => 'pending',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Create Homepage');

        $this->assertDatabaseHas('subtasks', [
            'title' => 'Create Homepage',
            'task_id' => $task->id,
        ]);
    }

    public function test_invalid_subtask_data_returns_validation_errors(): void
    {
        $response = $this->postJson('/api/subtasks', [
            'task_id' => 999,
            'title' => '',
            'description' => 'Invalid test data',
            'status' => 'invalid',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'task_id',
                'title',
                'status',
            ]);
    }

    public function test_subtask_belongs_to_a_task(): void
    {
        $task = Task::factory()->create();

        $subtask = Subtask::factory()->create([
            'task_id' => $task->id,
        ]);

        $this->assertEquals($task->id, $subtask->task->id);
    }
}