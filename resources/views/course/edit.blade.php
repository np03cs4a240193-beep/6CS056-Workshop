=
<x-layouts.app title="Edit Course">

    <div class="max-w-2xl mx-auto bg-white p-6 sm:p-8 rounded-xl border border-gray-200 shadow-sm">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Course
        </h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-wrap gap-3 pt-3">

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2.5 rounded-md hover:bg-blue-700 cursor-pointer">
                    Update Course
                </button>

                <a href="{{ route('courses.show', $course) }}"
                    class="bg-gray-200 text-gray-800 px-5 py-2.5 rounded-md hover:bg-gray-300">
                    Cancel
                </a>

            </div>
        </form>

    </div>

</x-layouts.app>
