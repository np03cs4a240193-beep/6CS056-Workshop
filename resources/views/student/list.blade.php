<x-layouts.app title="Students">
    <style>
        .page-actions { margin: 16px 0 24px; }
        .search-box { margin: 0 0 20px; }
        .search-box label { display: block; margin-bottom: 6px; font-weight: bold; }
        .search-box input { width: 320px; max-width: 100%; padding: 8px 10px; }
        #student-pagination { margin-top: 20px; display: flex; align-items: center; gap: 12px; }
        #student-pagination button { padding: 6px 14px; cursor: pointer; }
        #student-pagination button:disabled { cursor: not-allowed; }
        table td, table th { padding: 10px 12px; }
    </style>

    <h1>Students</h1>

    <div class="page-actions">
        <a href="{{ route('students.create') }}" class="btn">Add Student</a>
    </div>

    <div class="form-group search-box">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search by name, email or phone...">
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
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
    </div>

    <script>
        const csrfToken = "{{ csrf_token() }}";

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentTimeout;

        const tbody = document.querySelector('#student-table-body');

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;

            if (studentController) {
                studentController.abort();
            }
            studentController = new AbortController();

            const params = new URLSearchParams({ search: search, page: page });

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                tbody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                tbody.innerHTML =
                    `<tr><td colspan="5">Failed to load students. Please try again.</td></tr>`;
                console.error(error);
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5">No students found.</td></tr>`;
            }

            let rows = '';
            data.students.forEach(student => {
                rows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                            <form action="/students/${student.id}" method="POST" style="display:inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            });
            return rows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;
            nextButton.disabled = currentStudentPage === lastStudentPage;
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always starts from page 1
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentTimeout);
            studentTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>