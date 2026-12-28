<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Support\Facades\Hash;

test('registration hashes passwords and assigns the user role regardless of submitted role', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'New Staff',
        'email' => 'new.staff@example.test',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
        'role' => 'admin',
    ]);

    $user = User::where('email', 'new.staff@example.test')->firstOrFail();

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect();
    expect($user->role)->toBe('user')
        ->and($user->password)->not->toBe('StrongPass123!')
        ->and(Hash::check('StrongPass123!', $user->password))->toBeTrue();
});

test('registration rejects invalid email, missing fields, duplicate email, and mismatched passwords', function () {
    User::factory()->create(['email' => 'taken@example.test']);

    foreach ([
        ['name' => 'A', 'email' => 'not-an-email', 'password' => 'LongPassword1!', 'password_confirmation' => 'LongPassword1!'],
        ['name' => '', 'email' => '', 'password' => '', 'password_confirmation' => ''],
        ['name' => 'A', 'email' => 'taken@example.test', 'password' => 'LongPassword1!', 'password_confirmation' => 'LongPassword1!'],
        ['name' => 'A', 'email' => 'new@example.test', 'password' => 'LongPassword1!', 'password_confirmation' => 'DifferentPass1!'],
    ] as $input) {
        $this->post(route('register.store'), $input)->assertSessionHasErrors();
    }
});

test('login authenticates users and regenerates the session', function () {
    $user = User::factory()->create(['password' => Hash::make('CorrectPass123!')]);

    $this->get(route('login'))->assertOk();
    $oldSessionId = session()->getId();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'CorrectPass123!',
    ]);

    $response->assertRedirect(route('dashboard', ['current_team' => $user->currentTeam->slug]));
    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($oldSessionId);
});

test('invalid login credentials return a generic email error', function () {
    $user = User::factory()->create(['password' => Hash::make('CorrectPass123!')]);

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'WrongPass123!',
    ])->assertSessionHasErrors('email');

    $wrongPasswordMessage = session('errors')->first('email');

    $this->from(route('login'))->post(route('login.store'), [
        'email' => 'missing@example.test',
        'password' => 'WrongPass123!',
    ])->assertSessionHasErrors('email');

    expect(session('errors')->first('email'))->toBe($wrongPasswordMessage);
    $this->assertGuest();
});

test('unauthenticated users cannot access student or course pages', function () {
    foreach (['/students', '/students/create', '/courses', '/courses/create'] as $path) {
        $this->get($path)->assertRedirect(route('login'));
    }
});

test('logout invalidates the session and prevents further access', function () {
    $user = User::factory()->create();
    $this->get('/courses');
    $oldSessionToken = session()->token();

    $this->actingAs($user)->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();
    expect(session()->token())->not->toBe($oldSessionToken);
    $this->get('/courses')->assertRedirect(route('login'));
});

test('users see and manage only their own courses and cannot forge ownership', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherCourse = $owner->courses()->create([
        'name' => 'Private Course',
        'description' => 'Owned by another user',
        'duration' => 8,
        'fee' => 120,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($otherUser);
    $this->get(route('courses.index'))->assertDontSee('Private Course');
    $this->get(route('courses.show', $otherCourse))->assertForbidden();
    $this->get(route('courses.edit', $otherCourse))->assertForbidden();
    $this->put(route('courses.update', $otherCourse), [
        'name' => 'Forged Update',
        'description' => 'Not allowed',
        'duration' => 8,
        'fee' => 120,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertForbidden();
    $this->delete(route('courses.destroy', $otherCourse))->assertForbidden();

    $this->post(route('courses.store'), [
        'name' => 'My Course',
        'description' => 'Owned by the signed-in user',
        'duration' => 10,
        'fee' => 250,
        'difficulty' => 'Medium',
        'is_active' => 1,
        'user_id' => $owner->id,
    ])->assertRedirect(route('courses.index'));

    $createdCourse = Course::where('name', 'My Course')->firstOrFail();
    expect($createdCourse->user_id)->toBe($otherUser->id);
});

test('administrators can list and manage courses belonging to other users', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);
    $course = $owner->courses()->create([
        'name' => 'Owner Course',
        'description' => 'Course owned by a regular user',
        'duration' => 6,
        'fee' => 80,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
    Student::create([
        'name' => 'Institute Student',
        'email' => 'institute.student@example.test',
        'phone' => '5551234567',
    ]);

    $this->actingAs($admin);
    $this->get(route('courses.index'))->assertOk()->assertSee('Owner Course');
    $this->get(route('students.index'))->assertOk()->assertSee('Loading students...');
    $this->getJson(route('students.data'))->assertOk()->assertJsonFragment(['name' => 'Institute Student']);
    $this->get(route('courses.show', $course))->assertOk();
    $this->put(route('courses.update', $course), [
        'name' => 'Admin Updated Course',
        'description' => 'Updated by administrator',
        'duration' => 6,
        'fee' => 80,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertRedirect(route('courses.show', $course));
    $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);

    $this->post(route('courses.store'), [
        'name' => 'Admin Course',
        'description' => 'Created by an administrator',
        'duration' => 6,
        'fee' => 80,
        'difficulty' => 'Easy',
        'is_active' => 1,
    ])->assertRedirect(route('courses.index'));

    expect(Course::where('name', 'Admin Course')->firstOrFail()->user_id)->toBe($admin->id);
});

test('students are shared between authenticated users', function () {
    User::factory()->create();
    $anotherUser = User::factory()->create();
    $student = Student::create([
        'name' => 'Shared Student',
        'email' => 'shared.student@example.test',
        'phone' => '5551234567',
        'address' => 'Institute address',
        'date_of_birth' => '2002-02-02',
    ]);

    $this->actingAs($anotherUser);
    $this->get(route('students.index'))->assertOk()->assertSee('Loading students...');
    $this->getJson(route('students.data'))->assertOk()->assertJsonFragment(['name' => 'Shared Student']);
    $this->get(route('students.show', $student))->assertOk();
    $this->put(route('students.update', $student), [
        'name' => 'Updated Shared Student',
        'email' => 'shared.student@example.test',
        'phone' => '5551234567',
        'address' => 'Institute address',
        'date_of_birth' => '2002-02-02',
    ])->assertRedirect(route('students.show', $student));
    expect($student->fresh()->name)->toBe('Updated Shared Student');
    $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});

test('admin seeder stores an administrator password hash from the environment', function () {
    $originalPassword = getenv('ADMIN_PASSWORD');
    putenv('ADMIN_PASSWORD=SeedPass123!');

    try {
        app(AdminSeeder::class)->run();
    } finally {
        $originalPassword === false
            ? putenv('ADMIN_PASSWORD')
            : putenv("ADMIN_PASSWORD={$originalPassword}");
    }

    $admin = User::where('email', env('ADMIN_EMAIL', 'admin@example.com'))->firstOrFail();
    expect($admin->role)->toBe('admin')
        ->and(Hash::check('SeedPass123!', $admin->password))->toBeTrue();
});
