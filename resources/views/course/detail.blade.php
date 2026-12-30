<x-layouts.app title="Course Details">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Course Details
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            View the selected course information.
        </p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-5 sm:p-8 shadow-sm">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500">Course ID</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->id }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Course Name</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Duration</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fee</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->fee }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="mt-1 font-semibold text-gray-900">
                    {{ $course->description ?? 'No description available.' }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-8">

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2.5 text-white font-medium hover:bg-blue-700 transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-100 transition">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>