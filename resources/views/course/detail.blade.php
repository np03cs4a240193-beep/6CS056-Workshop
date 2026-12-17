
<x-layouts.app title="Course Details">

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-sm">

        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Course Details
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            View complete course information.
        </p>

        <div class="space-y-5">

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Course ID</p>
                <p class="font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Course Name</p>
                <p class="font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Description</p>
                <p class="text-gray-900">{{ $course->description }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Duration</p>
                <p class="font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Fee</p>
                <p class="font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="font-semibold text-gray-900">{{ $course->difficulty }}</p>
            </div>

            <div class="border-b border-gray-200 pb-3">
                <p class="text-sm text-gray-500">Status</p>

                @if($course->is_active)
                    <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                        Active
                    </span>
                @else
                    <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                        Inactive
                    </span>
                @endif
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-6">

            <a href="{{ route('courses.edit', $course) }}"
               class="bg-blue-600 text-white px-5 py-2.5 rounded-md hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-200 text-gray-800 px-5 py-2.5 rounded-md hover:bg-gray-300">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
