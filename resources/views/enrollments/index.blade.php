@extends('layouts.app')

@section('content')
        <h1 class="text-2xl font-bold mb-4">Enrollments</h1>

        <form action="{{ route('enrollments.store') }}" method="POST" class="mb-6">
            @csrf

            <select name="student_id" class="border p-2 mr-2" required>
                <option value="">Select Student</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>

            <select name="course_id" class="border p-2 mr-2" required>
                <option value="">Select Course</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-purple-600 text-white px-4 py-2">
                Enroll
            </button>
        </form>

        <table class="w-full bg-white shadow rounded">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2">Student</th>
                    <th class="p-2">Course</th>
                </tr>
            </thead>

            <tbody>
                @foreach($enrollments as $enrollment)
                <tr>
                    <td class="p-2">{{ $enrollment->student->name }}</td>
                    <td class="p-2">{{ $enrollment->course->title }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection