<x-layouts.app title="Student Details">

    <div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6 md:p-8">

        <!-- Page Heading -->
        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Student Details
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            View detailed student information.
        </p>

        <!-- Student Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-gray-200 pt-6">

            <!-- Student ID -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Student ID</p>

                <p class="font-medium text-gray-900">
                    {{ $student->id }}
                </p>
            </div>

            <!-- Student Name -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Name</p>

                <p class="font-medium text-gray-900">
                    {{ $student->name }}
                </p>
            </div>

            <!-- Email -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Email</p>

                <p class="font-medium text-gray-900 break-words">
                    {{ $student->email }}
                </p>
            </div>

            <!-- Phone -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Phone</p>

                <p class="font-medium text-gray-900">
                    {{ $student->phone }}
                </p>
            </div>

            <!-- Date of Birth -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Date of Birth</p>

                <p class="font-medium text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </p>
            </div>

            <!-- Age -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Age</p>

                <p class="font-medium text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

            <!-- Address -->
            <div class="md:col-span-2">

                <p class="text-sm text-gray-500 mb-1">Address</p>

                <p class="text-gray-900 leading-relaxed whitespace-pre-wrap break-words">{{ $student->address }}</p>

            </div>

        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium text-center">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-center">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>