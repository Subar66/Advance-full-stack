<x-layouts.app title="Students">
    <h1 class="mb-1 text-[2em] font-bold">Students</h1>
    <p class="mb-4 text-[#555555]">All students registered at the institute.</p>
    <a href="{{ route('students.create') }}" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Create Student</a>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[600px] border-collapse">
            <thead>
                <tr>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">ID</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Name</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Email</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Phone</th>
                    <th class="border border-[#cccccc] bg-gray-100 p-2 text-left font-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-[#cccccc] p-2">{{ $student->id }}</td>
                        <td class="border border-[#cccccc] p-2">{{ $student->name }}</td>
                        <td class="border border-[#cccccc] p-2">{{ $student->email }}</td>
                        <td class="border border-[#cccccc] p-2 whitespace-nowrap">{{ $student->phone }}</td>
                        <td class="border border-[#cccccc] p-2 whitespace-nowrap">
                            <a href="{{ route('students.show', $student) }}" class="mr-2 text-blue-700 underline hover:text-blue-900">View</a>
                            <a href="{{ route('students.edit', $student) }}" class="mr-2 text-blue-700 underline hover:text-blue-900">Edit</a>
                            <x-delete-form :action="route('students.destroy', $student)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border border-[#cccccc] p-2">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
