<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }
    public function store(Request $request)
{
    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course' => $request->course
    ]);

    return redirect('/');
}
public function delete($id)
{
    Student::find($id)->delete();
    return redirect('/');
}
public function edit($id)
{
    $student = Student::find($id);
    return view('students.edit', compact('student'));
}

public function update(Request $request, $id)
{
    $student = Student::find($id);
    $student->name = $request->name;
    $student->email = $request->email;
    $student->course = $request->course;
    $student->save();

    return redirect('/');
}
}