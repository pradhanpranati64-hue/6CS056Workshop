<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;

function createWorkshop5Course(User $owner, string $name): Course
{
    return $owner->courses()->create([
        'name' => $name,
        'description' => "Description for {$name}",
        'duration' => 8,
        'fee' => 120,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
}

function createWorkshop5Student(string $name, string $email, string $phone): Student
{
    return Student::create([
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
    ]);
}

test('course search returns matching courses owned by the authenticated user only', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownCourse = createWorkshop5Course($user, 'Laravel Essentials');
    createWorkshop5Course($user, 'Java Basics');
    $otherCourse = createWorkshop5Course($otherUser, 'Laravel Administration');

    $response = $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'laravel']));

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.id', $ownCourse->id)
        ->assertJsonMissing(['id' => $otherCourse->id]);
});

test('administrators can search courses belonging to all users', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $firstCourse = createWorkshop5Course($owner, 'Vue Fundamentals');
    $secondCourse = createWorkshop5Course($admin, 'Advanced Vue');

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'vue']))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['id' => $firstCourse->id])
        ->assertJsonFragment(['id' => $secondCourse->id]);
});

test('student index renders a view without querying student records', function () {
    $user = User::factory()->create();
    createWorkshop5Student('Existing Student', 'existing@example.test', '5551001000');
    $studentQueries = 0;

    DB::listen(function (QueryExecuted $query) use (&$studentQueries) {
        if (preg_match('/\bfrom\s+["`]?students\b/i', $query->sql)) {
            $studentQueries++;
        }
    });

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertViewMissing('students')
        ->assertSee('Loading students...');

    expect($studentQueries)->toBe(0);
});

test('student data endpoint paginates results with a manual page count', function () {
    $user = User::factory()->create();

    for ($index = 1; $index <= 23; $index++) {
        createWorkshop5Student(
            "Student {$index}",
            "student{$index}@example.test",
            '555'.str_pad((string) $index, 7, '0', STR_PAD_LEFT),
        );
    }

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 3)
        ->assertJsonCount(10, 'students')
        ->assertJsonPath('students.0.name', 'Student 11')
        ->assertJsonPath('students.9.name', 'Student 20');
});

test('student search matches name email and phone and returns an empty result safely', function () {
    $user = User::factory()->create();
    createWorkshop5Student('Ada Lovelace', 'ada@example.test', '5551234567');
    createWorkshop5Student('Grace Hopper', 'grace@example.test', '5557654321');

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'ada']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Ada Lovelace');

    $this->getJson(route('students.data', ['search' => '555765']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonPath('students.0.name', 'Grace Hopper');

    $this->getJson(route('students.data', ['search' => 'nobody']))
        ->assertOk()
        ->assertJsonCount(0, 'students')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1);
});

test('student pagination clamps requested pages beyond the final page', function () {
    $user = User::factory()->create();
    createWorkshop5Student('Only Student', 'only@example.test', '5550000000');

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 20]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(1, 'students');
});

test('search and student data endpoints require authentication', function () {
    $this->getJson(route('courses.search'))->assertUnauthorized();
    $this->getJson(route('students.data'))->assertUnauthorized();
});
