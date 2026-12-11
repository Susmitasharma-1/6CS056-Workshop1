<aside class="sidebar" id="sidebar">
    <div class="brand">
        <h1>Training Institute</h1>
        <p>Management System</p>
    </div>

    <nav>
        @auth
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                Courses
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link nav-logout-button">Logout</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}" class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                Login
            </a>
        @endguest
    </nav>

    <div class="sidebar-footer">
        6CS056 Advanced Full Stack Development<br>
        Workshop 4
    </div>
</aside>
