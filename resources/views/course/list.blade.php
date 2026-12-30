
<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div style="margin: 15px 0;">
        <input
            type="text"
            id="course-search"
            placeholder="Search courses by name..."
            style="padding: 8px; width: 300px;"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-table-body">
            <tr>
                <td colspan="7">Loading courses...</td>
            </tr>
        </tbody>
    </table>

    <script>
        const searchInput = document.getElementById('course-search');
        const tableBody = document.getElementById('course-table-body');

        let searchTimeout;
        let courseController;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        async function loadCourses() {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            tableBody.innerHTML =
                '<tr><td colspan="7">Loading courses...</td></tr>';

            const params = new URLSearchParams({
                search: searchInput.value
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: courseController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                tableBody.innerHTML = courses.map(course => `
                    <tr>
                        <td>${escapeHtml(course.id)}</td>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.duration)}</td>
                        <td>${escapeHtml(course.fee)}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                        <td>
                            <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>

                            <form method="POST"
                                action="/courses/${encodeURIComponent(course.id)}"
                                style="display:inline">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this course?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                `).join('');

            } catch (error) {
                if (error.name !== 'AbortError') {
                    tableBody.innerHTML =
                        '<tr><td colspan="7">Error loading courses. Please try again.</td></tr>';
                    console.error(error);
                }
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadCourses();
            }, 300);
        });

        loadCourses();
    </script>
</x-layouts.app>
