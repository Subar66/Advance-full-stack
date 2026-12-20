<x-layouts.app title="Course Details">
    <h1 class="mb-4 text-[2em] font-bold">Course Details</h1>

    <div class="mb-4 grid grid-cols-1 gap-x-6 gap-y-3 rounded border border-[#cccccc] p-4 md:grid-cols-2">
        <p><strong class="text-[#555555]">ID:</strong> {{ $course->id }}</p>
        <p><strong class="text-[#555555]">Name:</strong> <span class="font-bold">{{ $course->name }}</span></p>
        <p><strong class="text-[#555555]">Description:</strong> {{ $course->description }}</p>
        <p><strong class="text-[#555555]">Duration:</strong> {{ $course->duration }} weeks</p>
        <p><strong class="text-[#555555]">Fee:</strong> <span class="font-bold">{{ number_format($course->fee, 2) }}</span></p>
        <p><strong class="text-[#555555]">Difficulty:</strong> {{ $course->difficulty }}</p>
        <p><strong class="text-[#555555]">Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>
    </div>

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <a href="{{ route('courses.edit', $course) }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="inline-block rounded border border-gray-400 bg-gray-100 px-3.5 py-2 text-center text-sm text-black hover:bg-gray-200">Back to Courses</a>
    </div>
</x-layouts.app>
