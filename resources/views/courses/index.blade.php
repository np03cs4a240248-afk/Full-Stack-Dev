<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a class="btn" href="{{ route('courses.create') }}">
        Create Course
    </a>

    <!-- Course Search -->
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <!-- Course Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>

                    <td>{{ $course->name }}</td>

                    <td>{{ $course->duration }} weeks</td>

                    <td>{{ number_format($course->fee, 2) }}</td>

                    <td>{{ $course->difficulty }}</td>

                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <!-- Pagination -->
    <div id="course-pagination">
    {{ $courses->links() }}
</div>

<script>

    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let courseController = null;

    async function searchCourses(search) {

        // Cancel the previous request
        if (courseController) {
            courseController.abort();
        }

        // Create a new AbortController
        courseController = new AbortController();

        try {

            const params = new URLSearchParams({
                search: search
            });

            const response = await fetch(
                "{{ route('courses.search') }}?" + params,
                {
                    signal: courseController.signal
                }
            );

            // Check for server errors
            if (!response.ok) {
                throw new Error('Failed to load courses.');
            }

            const courses = await response.json();

            let rows = '';

            if (courses.length === 0) {

                rows = `
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                `;

            } else {

                courses.forEach(course => {
                    rows += buildTableRow(course);
                });

            }

            courseResults.innerHTML = rows;

            document.querySelector('#course-pagination').hidden = true;

        } catch (error) {

            // Ignore cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            // Handle genuine errors
            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;

            document.querySelector('#course-pagination').hidden = true;

        }
    }


    let searchTimeout;

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {

            searchCourses(this.value);

        }, 500);

    });


    function escapeHtml(value) {

        const element = document.createElement('div');
        element.textContent = value ?? '';
        return element.innerHTML;

    }


    function buildTableRow(course) {

        const csrfToken = "{{ csrf_token() }}";

        return `
            <tr>
                <td>${course.id}</td>

                <td>${escapeHtml(course.name)}</td>

                <td>${escapeHtml(course.duration)} weeks</td>

                <td>${Number(course.fee).toFixed(2)}</td>

                <td>${escapeHtml(course.difficulty)}</td>

                <td>${course.is_active ? 'Yes' : 'No'}</td>

                <td>
                    <a href="/courses/${course.id}">
                        View
                    </a>

                    <a href="/courses/${course.id}/edit">
                        Edit
                    </a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        style="display: inline;"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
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
    }

</script>

</x-layouts.app>