<x-layouts.app title="Create Student">
    <h1 class="mb-4 text-[2em] font-bold">Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST" class="w-full rounded border border-[#cccccc] bg-white p-4 sm:p-6 md:max-w-xl">
        @csrf

        <x-students.form :student="new \App\Models\Student()" />

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <button type="submit" class="inline-block cursor-pointer rounded bg-blue-600 px-3.5 py-2 text-center text-sm text-white hover:bg-blue-700">Create Student</button>
            <a href="{{ route('students.index') }}" class="inline-block rounded border border-gray-400 bg-gray-100 px-3.5 py-2 text-center text-sm text-black hover:bg-gray-200">Cancel</a>
        </div>
    </form>
</x-layouts.app>
