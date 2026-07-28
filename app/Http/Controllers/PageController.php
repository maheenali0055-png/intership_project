<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }

    public function about() {
        $info = [
            'appName' => 'My First Laravel App',
            'version' => '1.0'
        ];
        return view('about', $info);
    }

    // Students list view
    public function students()
    {
        $students = Student::all();
        return view('students', compact('students'));
    }

    // Create Form
    public function create()
    {
        return view('create_student');
    }

    // Store Data
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email',
            'phone'  => 'required',
            'course' => 'required'
        ]);

        Student::create([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'course' => $request->course,
        ]);

        return redirect('/students')->with('success', 'Student registered successfully!');
    }

    // Edit View Show karna
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('edit_student', compact('student'));
    }

    // Record Update karna
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email,'.$id,
            'phone'  => 'required',
            'course' => 'required'
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'course' => $request->course,
        ]);

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    // Record Delete karna
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }
}