<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Training Institute Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="app-shell flex min-h-screen">
        @include('components.navbar')

        <div class="sidebar-backdrop fixed inset-0 z-30 hidden bg-slate-900/50 md:hidden" id="sidebarBackdrop" hidden></div>

        <div class="main-wrap flex min-w-0 flex-1 flex-col">
            <header class="topbar sticky top-0 z-20 flex items-center gap-4 border-b border-slate-200 bg-white px-4 py-4 shadow-sm sm:px-6 lg:px-8">
                <button type="button" class="menu-btn inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500 md:hidden" id="menuButton" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">
                    <span class="sr-only">Open menu</span>
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M2 4.75A.75.75 0 0 1 2.75 4h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 4.75Zm0 5A.75.75 0 0 1 2.75 9h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 9.75Zm0 5a.75.75 0 0 1 .75-.75h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
                    </svg>
                    <span class="ml-2">Menu</span>
                </button>
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Training Institute</p>
                    <h2 class="truncate text-lg font-semibold text-slate-900 sm:text-xl">@yield('title', 'Dashboard')</h2>
                </div>
            </header>

            <main class="content flex-1">
                <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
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
                </div>
            </main>

            <footer class="app-footer border-t border-slate-200 bg-white px-4 py-4 text-sm text-slate-500 sm:px-6 lg:px-8">
                <div class="mx-auto flex w-full max-w-7xl flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <p>Training Institute Management System</p>
                    <p>&copy; {{ date('Y') }} Workshop 6</p>
                </div>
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
            backdrop.classList.toggle('hidden', !open);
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
