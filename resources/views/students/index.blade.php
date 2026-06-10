@extends('layouts.app')

@section('content')
        <h1 class="text-2xl font-bold mb-4">Students</h1>


<form action="{{ route('students.store') }}" method="POST" class="mb-6">
    @csrf
    <input type="text" name="name" placeholder="Name" class="border p-2 mr-2" required>
    <input type="email" name="email" placeholder="Email" class="border p-2 mr-2" required>
    <input type="text" name="class" placeholder="Class" class="border p-2 mr-2">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2">Add</button>
</form>

<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">Name</th>
            <th class="p-2">Email</th>
            <th class="p-2">Class</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td class="p-2">{{ $student->name }}</td>
            <td class="p-2">{{ $student->email }}</td>
            <td class="p-2">{{ $student->class }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
