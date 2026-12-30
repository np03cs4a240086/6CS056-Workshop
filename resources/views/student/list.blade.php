<x-layouts.app title="Students">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Students
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2.5 text-center text-white font-medium hover:bg-blue-700 transition">
            + Add Student
        </a>

    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($students as $student)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">{{ $student->id }}</td>

                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $student->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $student->email }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $student->phone }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-3">

                                    <a href="{{ route('students.show', $student) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        View
                                    </a>

                                    <a href="{{ route('students.edit', $student) }}"
                                       class="text-green-600 hover:text-green-800 font-medium">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('students.destroy', $student)"
                                    />

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>