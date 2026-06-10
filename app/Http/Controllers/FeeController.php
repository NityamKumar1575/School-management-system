<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fee;       // <-- import Fee model
use App\Models\Student;   // <-- import Student model

class FeeController extends Controller
{
    public function index()
    {
        return view('fees.index', [
            'fees' => Fee::with('student')->get(),
            'students' => Student::all()
        ]);
    }

public function store(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'amount'     => 'required|numeric',
        'status'     => 'required|in:paid,due',
        'due_date'   => 'nullable|date',
    ]);

    Fee::create([
        'student_id' => $request->student_id,
        'amount'     => $request->amount,
        'status'     => $request->status,
        'due_date'   => $request->due_date,
    ]);

    return redirect()->back()->with('success', 'Fee record added successfully!');
}

    public function update(Request $request, $id)
    {
        $fee = Fee::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:paid,due',
        ]);

        $fee->update($validated);

        return redirect()->back()->with('success', 'Fee status updated successfully!');
    }
}


