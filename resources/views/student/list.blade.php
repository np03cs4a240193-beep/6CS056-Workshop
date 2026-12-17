
<x-layouts.app title="Students">

    <div class="space-y-6">

        <!-- Page Heading -->
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Manage and view all registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-block rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">
                + Add Student
            </a>
        </div>

        <!-- Search Box -->
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <label for="student-search"
                   class="mb-2 block text-sm font-medium text-gray-700">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by name, email or phone..."
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            >
        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">

            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-center gap-4">

            <button type="button" id="student-previous" disabled
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-700">
                Page 1
            </span>

            <button type="button" id="student-next"
                    class="rounded-md bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>

        </div>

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

            const params = new URLSearchParams({
                search: search,
                page: page
            });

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
                    `<tr><td colspan="5" class="px-4 py-4 text-center text-red-600">Failed to load students. Please try again.</td></tr>`;

                console.error(error);
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return `<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500">No students found.</td></tr>`;
            }

            let rows = '';

            data.students.forEach(student => {
                rows += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">

                            <a href="/students/${student.id}"
                               class="mr-2 text-blue-600 hover:text-blue-800">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="mr-2 text-green-600 hover:text-green-800">
                                Edit
                            </a>

                            <form action="/students/${student.id}" method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                        class="rounded-md bg-red-600 px-3 py-1 text-white hover:bg-red-700 cursor-pointer">
                                    Delete
                                </button>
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

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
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
