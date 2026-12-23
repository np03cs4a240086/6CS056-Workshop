<nav class="navbar">
    <div class="container navbar-content">

        <a href="{{ url('/') }}" class="brand">
            Training Institute
        </a>

        <div class="nav-links">

            @auth
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>

                <span>Welcome, {{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="{{ request()->routeIs('register*') ? 'active' : '' }}">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login*') ? 'active' : '' }}">
                    Login
                </a>
            @endguest

        </div>
    </div>
</nav>