
<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div style="margin: 15px 0;">
        <input
            type="text"
            id="student-search"
            placeholder="Search by name, email or phone..."
            style="padding: 8px; width: 300px;"
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        <button type="button" id="prev-page" disabled>Previous</button>
        <span id="page-info">Page 1 of 1</span>
        <button type="button" id="next-page" disabled>Next</button>
    </div>

    <script>
        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const prevButton = document.getElementById('prev-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        let currentPage = 1;
        let lastPage = 1;
        let debounceTimer;
        let controller;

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

        async function loadStudents() {
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            tableBody.innerHTML =
                '<tr><td colspan="5">Loading students...</td></tr>';

            const params = new URLSearchParams({
                search: searchInput.value,
                page: currentPage
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                if (data.students.length === 0) {
                    tableBody.innerHTML =
                        '<tr><td colspan="5">No students found.</td></tr>';
                } else {
                    tableBody.innerHTML = data.students.map(student => `
                        <tr>
                            <td>${escapeHtml(student.id)}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>
                                <a href="/students/${encodeURIComponent(student.id)}">View</a>
                                <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
                                <form action="/students/${encodeURIComponent(student.id)}"
                                      method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this student?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    `).join('');
                }

                pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
                prevButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML =
                    '<tr><td colspan="5">Error loading students. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);

            debounceTimer = setTimeout(function () {
                currentPage = 1;
                loadStudents();
            }, 300);
        });

        prevButton.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                loadStudents();
            }
        });

        nextButton.addEventListener('click', function () {
            if (currentPage < lastPage) {
                currentPage++;
                loadStudents();
            }
        });

        loadStudents();
    </script>
</x-layouts.app>
