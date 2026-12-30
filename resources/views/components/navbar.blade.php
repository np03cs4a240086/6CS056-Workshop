<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between py-4 gap-4">

            <a href="{{ route('students.index') }}"
               class="text-xl font-bold hover:text-blue-300 transition">
                Training Institute
            </a>

            <div class="flex flex-col md:flex-row gap-2 md:gap-4">

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('students.*') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-blue-300 font-semibold' : '' }}">
                    Courses
                </a>

            </div>

        </div>

    </div>
</nav>