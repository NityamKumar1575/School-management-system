@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Courses</h1>

<form action="{{ route('courses.store') }}" method="POST" class="mb-6">
    @csrf
    <input type="text" name="title" placeholder="Title" class="border p-2 mr-2" required>
    <input type="text" name="code" placeholder="Code" class="border p-2 mr-2" required>
    <select name="teacher_id" class="border p-2 mr-2" required>
        <option value="">Assign Teacher</option>
        @foreach($teachers as $teacher)
            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2">Add</button>
</form>

<table class="w-full bg-white shadow rounded">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">Title</th>
            <th class="p-2">Code</th>
            <th class="p-2">Teacher</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courses as $course)
        <tr>
            <td class="p-2">{{ $course->title }}</td>
            <td class="p-2">{{ $course->code }}</td>
            <td class="p-2">{{ $course->teacher->name }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

