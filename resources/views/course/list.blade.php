<x-layouts.app title="Courses">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2.5 text-center text-white font-medium hover:bg-blue-700 transition">
            + Add Course
        </a>

    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">
                                {{ $course->id }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->fee }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3">
                                @if($course->is_active)
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-green-600 hover:text-green-800 font-medium">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>