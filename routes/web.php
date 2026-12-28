<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::inertia('/', 'welcome')->name('home');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';

Route::get('/students', function () {
    return view('student.list', ['students' => Student::all()]);
})->name('students.index');

Route::get('/students/create', fn () => view('student.create'))->name('students.create');

Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);
    $student = Student::create($validated);
    return redirect()->route('students.index')->with('success', "Student {$student->name} created successfully!");
})->name('students.store');

Route::get('/students/{id}', function ($id) {
    return view('student.detail', ['student' => Student::findOrFail($id)]);
})->name('students.show');

Route::get('/students/{id}/edit', function ($id) {
    return view('student.edit', ['student' => Student::findOrFail($id)]);
})->name('students.edit');

Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student->id)],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);
    $student->update($validated);
    return redirect()->route('students.show', $student->id)->with('success', 'Student updated successfully!');
})->name('students.update');

Route::delete('/students/{id}', function ($id) {
    Student::findOrFail($id)->delete();
    return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
})->name('students.destroy');

Route::get('/courses', fn () => view('course.list', ['courses' => Course::all()]))->name('courses.index');
Route::get('/courses/create', fn () => view('course.create'))->name('courses.create');
Route::post('/courses', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'required|boolean',
    ]);
    Course::create($validated);
    return redirect()->route('courses.index')->with('success', 'Course created successfully!');
})->name('courses.store');
Route::get('/courses/{id}', fn ($id) => view('course.detail', ['course' => Course::findOrFail($id)]))->name('courses.show');
Route::get('/courses/{id}/edit', fn ($id) => view('course.edit', ['course' => Course::findOrFail($id)]))->name('courses.edit');
Route::put('/courses/{id}', function (Request $request, $id) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'required|boolean',
    ]);
    Course::findOrFail($id)->update($validated);
    return redirect()->route('courses.show', $id)->with('success', 'Course updated successfully!');
})->name('courses.update');
Route::delete('/courses/{id}', function ($id) {
    Course::findOrFail($id)->delete();
    return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
})->name('courses.destroy');
