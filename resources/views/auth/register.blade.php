<x-layouts.app title="Register">

    <div class="flex items-center justify-center py-8 sm:py-12">

        <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-sm p-6 sm:p-8">

            <!-- Page Heading -->
            <div class="text-center mb-6">

                <h1 class="text-3xl font-bold text-gray-900">
                    Create an account
                </h1>

                <p class="text-sm text-gray-500 mt-2">
                    Register to manage your courses and students
                </p>

            </div>

            <!-- Validation Errors -->
            @if ($errors->any())

                <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">

                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- Registration Form -->
            <form method="POST"
                  action="{{ url('/register') }}"
                  class="space-y-4">

                @csrf

                <!-- Full Name -->
                <div>

                    <label for="name"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        required
                    >

                </div>

                <!-- Email Address -->
                <div>

                    <label for="email"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        required
                    >

                </div>

                <!-- Password -->
                <div>

                    <label for="password"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        required
                    >

                </div>

                <!-- Confirm Password -->
                <div>

                    <label for="password_confirmation"
                           class="block text-sm font-medium text-gray-700 mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        class="block w-full bg-white border border-gray-300 rounded-md px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        required
                    >

                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-md font-medium cursor-pointer mt-2"
                >
                    Register
                </button>

            </form>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-500 mt-6">

                Already have an account?

                <a href="{{ route('login') }}"
                   class="text-blue-600 hover:text-blue-800 hover:underline font-medium">
                    Login
                </a>

            </p>

        </div>

    </div>

</x-layouts.app>