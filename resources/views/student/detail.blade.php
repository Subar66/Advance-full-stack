<x-layouts.app title="Student Details">
    <h1 class="mb-4 text-[2em] font-bold">Student Details</h1>

    <div class="mb-4 grid grid-cols-1 gap-x-6 gap-y-3 rounded border border-[#cccccc] p-4 md:grid-cols-2">
        <p><strong class="text-[#555555]">ID:</strong> {{ $student->id }}</p>
        <p><strong class="text-[#555555]">Name:</strong> <span class="font-bold">{{ $student->name }}</span></p>
        <p><strong class="text-[#555555]">Email:</strong> {{ $student->email }}</p>
        <p><strong class="text-[#555555]">Phone:</strong> {{ $student->phone }}</p>
        <p><strong class="text-[#555555]">Address:</strong> {{ $student->address }}</p>
        <p><strong class="text-[#555555]">Date of Birth:</strong> {{ $student->date_of_birth?->format('d M Y') }}</p>
        <p><strong class="text-[#555555]">Age:</strong> {{ $student->age ?? 'Not available' }}</p>
    </div>

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <a href="{{ route('students.edit', $student) }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Edit Student</a>
        <a href="{{ route('students.index') }}" class="inline-block rounded border border-gray-400 bg-gray-100 px-3.5 py-2 text-center text-sm text-black hover:bg-gray-200">Back to Students</a>
    </div>
</x-layouts.app>
