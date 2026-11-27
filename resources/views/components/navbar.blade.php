<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            Training Institute
        </a>

        <div class="navbar-nav">

            @auth

                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
                   href="{{ route('students.index') }}">Students</a>

                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                   href="{{ route('courses.index') }}">Courses</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light ms-2">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                   href="{{ route('login') }}">Login</a>

                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}"
                   href="{{ route('register') }}">Register</a>

            @endguest

        </div>
    </div>
</nav>