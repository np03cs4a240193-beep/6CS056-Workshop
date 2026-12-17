
<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <h1 class="mb-2 text-2xl font-bold text-gray-900">
            Student Details
        </h1>

        <p class="mb-6 text-sm text-gray-500">
            View complete student information.
        </p>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Student ID</p>
                <p class="font-semibold text-gray-900">{{ $student->id }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold text-gray-900">{{ $student->email }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-semibold text-gray-900">{{ $student->phone }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-semibold text-gray-900">{{ $student->address }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Age</p>
                <p class="font-semibold text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        <div class="mt-6 flex flex-wrap gap-3">

            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md bg-gray-200 px-4 py-2 text-gray-800 hover:bg-gray-300">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
