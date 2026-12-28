<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course api supports listing and CRUD with resource responses', function () {
    $course = Course::create([
        'name' => 'Web Development',
        'description' => 'A practical web course',
        'duration' => 12,
        'fee' => 499.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonPath('data.0.id', $course->id);

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Web Development');

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Advanced Web Development',
        'description' => 'An advanced practical web course',
        'duration' => 16,
        'fee' => 599.99,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])->assertOk()->assertJsonPath('data.is_active', false);

    $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

test('course api validates create requests and returns json errors', function () {
    $this->postJson('/api/courses', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
});
