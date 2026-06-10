@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Fee Management</h1>

<form action="{{ route('fees.store') }}" method="POST" class="mb-6">
    @csrf
    <select name="student_id" class="border p-2 mr-2" required>
        @foreach($students as $student)
            <option value="{{ $student->id }}">{{ $student->name }}</option>
        @endforeach
    </select>
    <input type="number" step="0.01" name="amount" placeholder="Amount" class="border p-2 mr-2" required>
    <select name="status" class="border p-2 mr-2" required>
        <option value="paid">Paid</option>
        <option value="due">Due</option>
    </select>
    <input type="date" name="due_date" class="border p-2 mr-2">
    <button type="submit" class="bg-green-600 text-white px-4 py-2">Add</button>
</form>

<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">Student</th>
            <th class="p-2">Amount</th>
            <th class="p-2">Status</th>
            <th class="p-2">Due Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fees as $fee)
        <tr>
            <td class="p-2">{{ $fee->student->name }}</td>
            <td class="p-2">{{ $fee->amount }}</td>
            <td class="p-2">{{ ucfirst($fee->status) }}</td>
            <td class="p-2">{{ $fee->due_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
