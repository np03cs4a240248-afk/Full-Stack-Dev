<x-layouts.app title="Students">

    <h1>Students</h1>

    <a class="btn" href="{{ route('students.create') }}">
        Create Student
    </a>

    <!-- Student Search -->
    <div class="form-group">

        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >

    </div>

    <!-- Student Table -->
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

    <!-- Student Pagination -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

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
                        <td colspan="5">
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
                        <td colspan="5">No students found.</td>
                    </tr>
                `;

            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>

                        <td>${escapeHtml(student.name)}</td>

                        <td>${escapeHtml(student.email)}</td>

                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <a href="/students/${student.id}">
                                View
                            </a>

                            <a href="/students/${student.id}/edit">
                                Edit
                            </a>

                            <form
                                action="/students/${student.id}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this student?')"
                            >

                                <input type="hidden"
                                    name="_token"
                                    value="${csrfToken}">

                                <input type="hidden"
                                    name="_method"
                                    value="DELETE">

                                <button type="submit" class="btn">
                                    Delete
                                </button>

                            </form>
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