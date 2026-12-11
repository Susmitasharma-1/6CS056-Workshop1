<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Training Institute Management System</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <h1>Training Institute</h1>
                <p>Management System</p>
            </div>

            <nav>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    Students
                </a>
                <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    Courses
                </a>
            </nav>

            <div class="sidebar-footer">
                6CS056 Advanced Full Stack Development<br>
                Workshop 1
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

        <div class="main-wrap">
            <header class="topbar">
                <button type="button" class="menu-btn" id="menuButton" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">
                    Menu
                </button>
                <h2>@yield('title', 'Dashboard')</h2>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer">
                Training Institute Management System &mdash; Workshop 1
            </footer>
        </div>
    </div>

    <script>
        // Toggle the sidebar on small screens.
        var sidebar = document.getElementById('sidebar');
        var backdrop = document.getElementById('sidebarBackdrop');
        var menuButton = document.getElementById('menuButton');

        function setSidebar(open) {
            sidebar.classList.toggle('open', open);
            backdrop.hidden = !open;
            menuButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        menuButton.addEventListener('click', function () {
            setSidebar(!sidebar.classList.contains('open'));
        });

        backdrop.addEventListener('click', function () {
            setSidebar(false);
        });
    </script>
</body>
</html>
