<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller {
    public function index() {
        return view('students.index', ['students' => Student::all()]);
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'class' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
        ]);

        Student::create($validated);

        return redirect()->back()->with('success','Student added!');
    }
}
