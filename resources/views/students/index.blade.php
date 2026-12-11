<x-layouts.app title="Students">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Students
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage and view all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium text-center">
            + Create Student
        </a>

    </div>

    <!-- Main Table Panel -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

        <!-- Student Search -->
        <div class="mb-6">

            <label for="student-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full sm:max-w-sm bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >

        </div>

        <!-- Responsive Student Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">Phone</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body"
                       class="divide-y divide-gray-200 text-gray-700">

                    {{-- Students will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

        <!-- Student Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-center gap-4 mt-6 pt-4 border-t border-gray-200">

            <button
                type="button"
                id="student-previous"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                disabled
            >
                Previous
            </button>

            <span id="student-page"
                  class="text-sm font-medium text-gray-700">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                disabled
            >
                Next
            </button>

        </div>

    </div>

    <!-- JavaScript -->
    <script>

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;

        // Load students from the server
        async function loadStudents(page = 1) {

            // Cancel the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new controller
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                const response = await fetch(
                    "{{ route('students.data') }}?" + params,
                    {
                        signal: studentController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5"
                            class="px-4 py-8 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;

            }
        }

        // Escape HTML for security
        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;

        }

        // Generate student table rows
        function renderStudents(data) {

            let studentTableRows = '';

            const csrfToken = "{{ csrf_token() }}";

            if (data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5"
                            class="px-4 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="hover:bg-gray-50 transition-colors">

                        <td class="px-4 py-3">
                            ${student.id}
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-4 py-3">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-4 py-3 whitespace-nowrap">

                            <div class="flex items-center gap-2">

                                <a href="/students/${student.id}"
                                   class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-md">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit"
                                   class="inline-block bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md">
                                    Edit
                                </a>

                                <form
                                    action="/students/${student.id}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Are you sure you want to delete this student?')"
                                >

                                    <input type="hidden"
                                           name="_token"
                                           value="${csrfToken}">

                                    <input type="hidden"
                                           name="_method"
                                           value="DELETE">

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md cursor-pointer">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>
                `;

            });

            return studentTableRows;

        }

        // Update pagination buttons
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;

        }

        // Load students when the page opens
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        // Next page button
        document.querySelector('#student-next')
            .addEventListener('click', function () {

                if (currentStudentPage < lastStudentPage) {

                    loadStudents(currentStudentPage + 1);

                }

            });

        // Previous page button
        document.querySelector('#student-previous')
            .addEventListener('click', function () {

                if (currentStudentPage > 1) {

                    loadStudents(currentStudentPage - 1);

                }

            });

        // Student search with debouncing
        let studentSearchTimeout;

        document.querySelector('#student-search')
            .addEventListener('input', function () {

                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => {

                    loadStudents(1);

                }, 500);

            });

    </script>

</x-layouts.app>