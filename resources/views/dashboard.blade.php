@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<!-- Chatbot Widget -->
<div id="chatbot" class="fixed bottom-4 right-4 bg-white shadow-lg rounded-lg w-80">
    <div class="p-2 bg-indigo-600 text-white font-bold">AI Chatbot</div>
    <div id="chat-messages" class="p-3 h-64 overflow-y-auto text-sm"></div>
    <form id="chat-form" class="flex p-2">
        <input type="text" id="chat-input" class="flex-1 border rounded p-2" placeholder="Ask me anything...">
        <button class="bg-indigo-600 text-white px-3 ml-2 rounded hover:bg-pink-500 transition">Send</button>
    </form>
</div>

<script>
document.getElementById('chat-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const message = input.value.trim();
    if (!message) {
        return;
    }

    input.value = '';
    const chatBox = document.getElementById('chat-messages');
    chatBox.innerHTML += `<div class="text-right mb-2"><span class="bg-indigo-100 px-2 py-1 rounded">${message}</span></div>`;

    try {
        const response = await fetch('/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message })
        });

        const data = await response.json();

        if (!response.ok) {
            const errorText = data.reply || 'Unable to contact chatbot service.';
            chatBox.innerHTML += `<div class="text-left mb-2 text-red-600"><span class="bg-gray-100 px-2 py-1 rounded">Error: ${errorText}</span></div>`;
        } else {
            chatBox.innerHTML += `<div class="text-left mb-2"><span class="bg-gray-100 px-2 py-1 rounded">${data.reply}</span></div>`;
        }
    } catch (error) {
        chatBox.innerHTML += `<div class="text-left mb-2 text-red-600"><span class="bg-gray-100 px-2 py-1 rounded">Network error: ${error.message}</span></div>`;
    }

    chatBox.scrollTop = chatBox.scrollHeight;
});
</script>


<div class="mb-6">
    <img 
        src="{{ asset('images/school.jpg') }}" 
        alt="Dashboard Image"
        class="w-full h-64 object-cover rounded-xl shadow-lg"
    >
</div>


<!-- Grid layout with all sections docked left -->
<div class="grid grid-cols-5 gap-6"> 
    <!-- Students -->
    <div class="bg-white shadow p-4 rounded">
        <h2 class="text-lg font-semibold">Students</h2>
        <p class="text-2xl">{{ \App\Models\Student::count() }}</p>
    </div>

    <!-- Teachers -->
    <div class="bg-white shadow p-4 rounded">
        <h2 class="text-lg font-semibold">Teachers</h2>
        <p class="text-2xl">{{ \App\Models\Teacher::count() }}</p>
    </div>

    <!-- Courses -->
    <div class="bg-white shadow p-4 rounded">
        <h2 class="text-lg font-semibold">Courses</h2>
        <p class="text-2xl">{{ \App\Models\Course::count() }}</p>
    </div>

    <!-- Enrollments -->
    <div class="bg-white shadow p-4 rounded">
        <h2 class="text-lg font-semibold">Enrollments</h2>
        <p class="text-2xl">{{ \App\Models\Enrollment::count() }}</p>
    </div>

    <!-- Fees -->
    <div class="bg-white shadow p-4 rounded col-span-1">
        <h2 class="text-lg font-semibold">Fees</h2>
        <p class="text-lg">Paid: ₹{{ \App\Models\Fee::where('status','paid')->sum('amount') }}</p>
        <p class="text-lg">Due: ₹{{ \App\Models\Fee::where('status','due')->sum('amount') }}</p>
    </div>
</div>

<!-- Fees Table docked below but aligned left -->
<div class="bg-white shadow p-6 rounded mt-8">
    <h2 class="text-2xl font-bold mb-4">Fees</h2>
    <table class="w-full bg-white shadow rounded">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">Student</th>
                <th class="p-2">Amount</th>
                <th class="p-2">Status</th>
                <th class="p-2">Due Date</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Fee::with('student')->get() as $fee)
            <tr>
                <td class="p-2">{{ $fee->student->name }}</td>
                <td class="p-2">₹{{ $fee->amount }}</td>
                <td class="p-2">
                    @if($fee->status === 'paid')
                        <span class="text-green-600 font-semibold">Paid</span>
                    @else
                        <span class="text-red-600 font-semibold">Due</span>
                    @endif
                </td>
                <td class="p-2">{{ $fee->due_date ?? '-' }}</td>
                <td class="p-2">
                    <form action="{{ route('fees.update', $fee->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="border p-1">
                            <option value="paid" {{ $fee->status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="due" {{ $fee->status === 'due' ? 'selected' : '' }}>Due</option>
                        </select>
                        <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded ml-2">
                            Update
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>

@endsection



