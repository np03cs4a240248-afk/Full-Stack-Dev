<nav class="navbar">

    <a href="{{ url('/') }}" class="navbar-brand">
        Training Institute
    </a>

    <div class="navbar-links">

        @guest

            <a href="{{ route('register') }}">Register</a>

            <a href="{{ route('login') }}">Login</a>

        @endguest

        @auth

            <a href="{{ route('courses.index') }}">Courses</a>

            <a href="{{ route('students.index') }}">Students</a>

            <span class="navbar-user">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>

            </form>

        @endauth

    </div>

</nav>