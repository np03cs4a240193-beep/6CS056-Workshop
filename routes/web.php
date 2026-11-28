
<?php

use App\Models\Student;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/student/create", function () {
    return view("student.create");
});

Route::post("/student", function (Request $request) {
    $student_data = $request->validate([
        'name' => 'required',
        'email' => 'required',
        'phone' => 'required',
        'address' => 'required',
        'date_of_birth' => 'required',
    ]);

    $student = Student::create($student_data);

    return "Student {$student->name} created successfully!";
});

// Display all students
Route::get("/students", function () {

    $students = Student::all();

    return view("student.list", [
        'students' => $students
    ]);

});

// View individual student
Route::get("/student/{id}", function ($id) {

    $student = Student::findOrFail($id);

    return view("student.detail", [
        'student' => $student
    ]);

});

// Edit student
Route::get("/student/{id}/edit", function ($id) {

    $student = Student::findOrFail($id);

    return view("student.edit", [
        'student' => $student
    ]);

});

// Update student
Route::put("/student/{id}", function (Request $request, $id) {

    $student = Student::findOrFail($id);

    $student->update($request->only([
        'name',
        'email',
        'phone',
        'address',
        'date_of_birth',
    ]));

    return redirect('/students');

});

// Delete student
Route::delete('/student/{id}', function ($id) {

    $student = Student::findOrFail($id);

    $student->delete();

    return redirect('/students');

});