<x-layouts.app title="Create Course">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Add Course
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Enter the course information below.
        </p>
    </div>

    <div class="max-w-2xl rounded-lg border border-gray-200 bg-white p-5 sm:p-8 shadow-sm">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            @include('course._form', [
                'course' => new \App\Models\Course()
            ])

            <div class="flex flex-wrap gap-3 mt-6">

                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-white font-medium hover:bg-blue-700 transition">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>
