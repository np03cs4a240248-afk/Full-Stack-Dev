
<x-layouts.app>

    <div class="auth-container">
        <div class="auth-card">

            <h1>Create an account</h1>
            <p class="auth-subtitle">
                Join the Training Institute today
            </p>

            @if ($errors->any())
                <ul class="auth-errors">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ url('/register') }}">

                @csrf

                <div class="auth-group">
                    <label for="name">Full Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="Enter your name"
                           value="{{ old('name') }}"
                           required>
                </div>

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

                <div class="auth-group">
                    <label for="password_confirmation">
                        Confirm Password
                    </label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Confirm your password"
                           required>
                </div>

                <button type="submit" class="auth-button">
                    Create Account
                </button>

            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>

        </div>
    </div>

</x-layouts.app>
