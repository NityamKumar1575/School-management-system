<?php

namespace App\Http\Controllers;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller {
    public function index() {
        return view('enrollments.index', [
            'enrollments' => Enrollment::with(['student','course'])->get(),
            'students' => Student::all(),
            'courses' => Course::all()
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(function ($query) use ($request) {
                    return $query->where('student_id', $request->student_id);
                }),
            ],
        ]);

        Enrollment::create($validated);
        return redirect()->back()->with('success','Enrollment added!');
    }

    public function show($id) {
        return view('enrollments.show', ['enrollment' => Enrollment::with(['student','course'])->findOrFail($id)]);
    }

    public function update(Request $request, $id) {
        $enrollment = Enrollment::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(function ($query) use ($request) {
                    return $query->where('student_id', $request->student_id);
                })->ignore($enrollment->id),
            ],
        ]);

        $enrollment->update($validated);
        return redirect()->back()->with('success','Enrollment updated!');
    }

    public function destroy($id) {
        Enrollment::destroy($id);
        return redirect()->back()->with('success','Enrollment deleted!');
    }
}

