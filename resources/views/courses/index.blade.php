<x-layouts.app title="Courses">

    <!-- Page Heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage and view all available courses.
            </p>
        </div>

        <a class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium text-center"
           href="{{ route('courses.create') }}">
            + Create Course
        </a>

    </div>

    <!-- Main Table Panel -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

        <!-- Course Search -->
        <div class="mb-6">

            <label for="course-search"
                   class="block text-sm font-medium text-gray-700 mb-2">
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full sm:max-w-sm bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            >

        </div>

        <!-- Responsive Course Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-600">

                    <tr>
                        <th class="px-4 py-3 font-semibold">ID</th>
                        <th class="px-4 py-3 font-semibold">Name</th>
                        <th class="px-4 py-3 font-semibold">Duration</th>
                        <th class="px-4 py-3 font-semibold">Fee</th>
                        <th class="px-4 py-3 font-semibold">Difficulty</th>
                        <th class="px-4 py-3 font-semibold">Active</th>
                        <th class="px-4 py-3 font-semibold">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results"
                       class="divide-y divide-gray-200 text-gray-700">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50 transition-colors">

                            <td class="px-4 py-3">
                                {{ $course->id }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3">
                                {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3">

                                <span class="inline-block px-2 py-1 rounded-full text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>

                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-md">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-block bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md">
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
                            <td colspan="7"
                                class="px-4 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div id="course-pagination"
             class="mt-6 pt-4 border-t border-gray-200">

            {{ $courses->links() }}

        </div>

    </div>

    <!-- JavaScript -->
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
                            <td colspan="7"
                                class="px-4 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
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

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7"
                            class="px-4 py-8 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

                document.querySelector('#course-pagination').hidden = true;

            }
        }

        // Search with debouncing
        let searchTimeout;

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {

                searchCourses(this.value);

            }, 500);

        });

        // Escape HTML for security
        function escapeHtml(value) {

            const element = document.createElement('div');

            element.textContent = value ?? '';

            return element.innerHTML;

        }

        // Generate course table rows
        function buildTableRow(course) {

            const csrfToken = "{{ csrf_token() }}";

            return `
                <tr class="hover:bg-gray-50 transition-colors">

                    <td class="px-4 py-3">
                        ${course.id}
                    </td>

                    <td class="px-4 py-3 font-medium text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">
                        ${escapeHtml(course.duration)} weeks
                    </td>

                    <td class="px-4 py-3">
                        ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-4 py-3">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-4 py-3">

                        <span class="inline-block px-2 py-1 rounded-full text-xs font-medium ${course.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}">
                            ${course.is_active ? 'Yes' : 'No'}
                        </span>

                    </td>

                    <td class="px-4 py-3 whitespace-nowrap">

                        <div class="flex items-center gap-2">

                            <a href="/courses/${course.id}"
                               class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-md">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="inline-block bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md">
                                Edit
                            </a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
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
        }

    </script>

</x-layouts.app>