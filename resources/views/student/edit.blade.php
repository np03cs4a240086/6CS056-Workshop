<x-layouts.app title="Edit Student">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Edit Student
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Update the student's information.
        </p>
    </div>

    <div class="max-w-2xl rounded-lg border border-gray-200 bg-white p-5 sm:p-8 shadow-sm">

        <form action="{{ route('students.update', $student) }}" method="POST">

            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex flex-wrap gap-3 mt-6">
                <button type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2.5 text-white font-medium hover:bg-blue-700 transition">
                    Update Student
                </button>

                <a href="{{ route('students.show', $student) }}"
                   class="rounded-md border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</x-layouts.app>