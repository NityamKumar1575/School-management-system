<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller {
    public function index() {
        return view('courses.index', [
            'courses' => Course::with('teacher')->get(),
            'teachers' => Teacher::all()
        ]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        Course::create($validated);
        return redirect()->back()->with('success','Course added!');
    }

    public function show($id) {
        return view('courses.show', ['course' => Course::with('teacher')->findOrFail($id)]);
    }

    public function update(Request $request, $id) {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => ['required','string','max:255', Rule::unique('courses','code')->ignore($course->id)],
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $course->update($validated);
        return redirect()->back()->with('success','Course updated!');
    }

    public function destroy($id) {
        Course::destroy($id);
        return redirect()->back()->with('success','Course deleted!');
    }
}

