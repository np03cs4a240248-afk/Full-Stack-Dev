
<x-layouts.app>

    <div class="auth-container">
        <div class="auth-card">

            <h1>Welcome back</h1>
            <p class="auth-subtitle">
                Login to manage your courses and students
            </p>

            @if ($errors->any())
                <ul class="auth-errors">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ url('/login') }}">

                @csrf

                <div class="auth-group">
                    <label for="email">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="auth-group">
                    <label for="password">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           required>
                </div>

                <button type="submit" class="auth-button">
                    Login
                </button>

            </form>

            <p class="auth-footer">
                Don't have an account?
                <a href="{{ route('register') }}">Register</a>
            </p>

        </div>
    </div>

</x-layouts.app>
