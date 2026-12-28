<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student api supports listing and CRUD with resource responses', function () {
    $student = Student::create([
        'name' => 'Asha Patel',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'address' => 'Main Street',
        'date_of_birth' => '2000-04-12',
    ]);

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonPath('data.0.id', $student->id)
        ->assertJsonPath('data.0.date_of_birth', '2000-04-12');

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.email', 'asha@example.com');

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Asha Patel Updated',
        'email' => 'asha@example.com',
        'phone' => '5551234567',
        'address' => null,
        'date_of_birth' => '2000-04-12',
    ])->assertOk()->assertJsonPath('data.name', 'Asha Patel Updated');

    $this->deleteJson("/api/students/{$student->id}")->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('student api validates create requests and returns json errors', function () {
    $this->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});
