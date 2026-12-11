<x-layouts.app title="Edit Student">

    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6 md:p-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-2">
            Edit Student
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            Update the student information below.
        </p>

        <form action="{{ route('students.update', $student) }}"
              method="POST"
              class="space-y-4">

            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium cursor-pointer">
                    Update Student
                </button>

                <a href="{{ route('students.show', $student) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-center">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</x-layouts.app>