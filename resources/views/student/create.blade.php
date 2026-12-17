
<x-layouts.app title="Create Student">
    <div class="mx-auto max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">
            Create Student
        </h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 cursor-pointer">
                    Create Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</x-layouts.app>
