<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_task()
    {
        $payload = ['title' => 'Buy milk'];

        $this->postJson('/api/tasks', $payload)
            ->assertCreated()
            ->assertJsonPath('title', 'Buy milk')
            ->assertJsonPath('completed', false);

        $this->assertDatabaseHas('tasks', ['title' => 'Buy milk']);
    }

    public function test_list_tasks()
    {
        Task::factory()->count(3)->create();

        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id','title','completed','created_at','updated_at']
                ]
            ]);
    }

    public function test_toggle_task()
    {
        $task = Task::factory()->create(['completed' => false]);

        $this->patchJson("/api/tasks/{$task->id}/toggle")
            ->assertOk()
            ->assertJsonPath('completed', true);

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'completed' => true]);
    }

    public function test_delete_task()
    {
        $task = Task::factory()->create();

        $this->deleteJson("/api/tasks/{$task->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}

