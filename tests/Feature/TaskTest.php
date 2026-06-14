<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user can create task', function () {

    $response = $this->post('/tasks', [
        'title' => 'Belajar Laravel',
        'description' => 'Belajar TDD',
        'due_date' => now()->addDay()->format('Y-m-d')
    ]);

    $response->assertStatus(302);

    $this->assertDatabaseHas('tasks', [
        'title' => 'Belajar Laravel'
    ]);
});
