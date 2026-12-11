<x-layouts.app title="Course Details">

    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6 md:p-8">

        <!-- Page Heading -->
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Course Details
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            View detailed course information.
        </p>

        <!-- Course Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-gray-200 pt-6">

            <!-- Course ID -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Course ID</p>

                <p class="font-medium text-gray-900">
                    {{ $course->id }}
                </p>
            </div>

            <!-- Course Name -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Name</p>

                <p class="font-medium text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <!-- Duration -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Duration</p>

                <p class="font-medium text-gray-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <!-- Fee -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Fee</p>

                <p class="font-medium text-gray-900">
                    {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <!-- Difficulty -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Difficulty</p>

                <p class="font-medium text-gray-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            <!-- Active Status -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Active</p>

                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </span>
            </div>

            <!-- Description -->
            <div class="md:col-span-2">

                <p class="text-sm text-gray-500 mb-1">
                    Description
                </p>

                <p class="text-gray-900 leading-relaxed whitespace-pre-wrap break-words">{{ $course->description }}</p>

            </div>

        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('courses.edit', $course) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium text-center">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-center">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>