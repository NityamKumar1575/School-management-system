<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller {
    public function index() {
        return view('teachers.index', ['teachers' => Teacher::all()]);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','email','max:255', Rule::unique('teachers','email')],
            'subject' => 'nullable|string|max:255',
        ]);

        Teacher::create($validated);
        return redirect()->back()->with('success','Teacher added!');
    }

    public function show($id) {
        return view('teachers.show', ['teacher' => Teacher::findOrFail($id)]);
    }

    public function update(Request $request, $id) {
        $teacher = Teacher::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','email','max:255', Rule::unique('teachers','email')->ignore($teacher->id)],
            'subject' => 'nullable|string|max:255',
        ]);

        $teacher->update($validated);
        return redirect()->back()->with('success','Teacher updated!');
    }

    public function destroy($id) {
        Teacher::destroy($id);
        return redirect()->back()->with('success','Teacher deleted!');
    }
}
