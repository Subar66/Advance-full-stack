<x-layouts.app title="Courses">
    <h1 class="mb-1 text-[2em] font-bold">Courses</h1>
    <p class="mb-4 text-[#555555]">All courses offered by the institute.</p>
    <a href="{{ route('courses.create') }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Create Course</a>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[600px] border-collapse">
            <thead>
                <tr>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">ID</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Name</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Duration</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Fee</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Difficulty</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Active</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-[#cccccc] p-2">{{ $course->id }}</td>
                        <td class="border border-[#cccccc] p-2">{{ $course->name }}</td>
                        <td class="border border-[#cccccc] p-2 whitespace-nowrap">{{ $course->duration }} weeks</td>
                        <td class="border border-[#cccccc] p-2 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
                        <td class="border border-[#cccccc] p-2">{{ $course->difficulty }}</td>
                        <td class="border border-[#cccccc] p-2">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="border border-[#cccccc] p-2 whitespace-nowrap">
                            <a href="{{ route('courses.show', $course) }}" class="mr-2 text-blue-700 underline hover:text-blue-900">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="mr-2 text-blue-700 underline hover:text-blue-900">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="border border-[#cccccc] p-2">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
