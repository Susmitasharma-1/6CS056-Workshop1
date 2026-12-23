<aside id="sidebar" class="sidebar fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full transform flex-col bg-slate-900 text-slate-100 shadow-xl transition-transform duration-200 ease-in-out md:static md:translate-x-0 md:shadow-none">
    <div class="border-b border-slate-700/80 px-6 py-6">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">6CS056</p>
        <h1 class="mt-2 text-xl font-bold leading-tight text-white">Training Institute</h1>
        <p class="mt-1 text-sm text-slate-300">Management System</p>
    </div>

    <nav class="flex flex-1 flex-col gap-1 px-4 py-5" aria-label="Main navigation">
        @php
            $navBase = 'flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition duration-150 ease-in-out';
            $navInactive = 'text-slate-300 hover:bg-slate-800 hover:text-white';
            $navActive = 'bg-blue-600 text-white shadow-sm';
        @endphp

        @auth
            <a href="{{ route('dashboard') }}" class="nav-link {{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navInactive }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                Dashboard
            </a>
            <a href="{{ route('students.index') }}" class="nav-link {{ $navBase }} {{ request()->routeIs('students.*') ? $navActive : $navInactive }}" @if(request()->routeIs('students.*')) aria-current="page" @endif>
                Students
            </a>
            <a href="{{ route('courses.index') }}" class="nav-link {{ $navBase }} {{ request()->routeIs('courses.*') ? $navActive : $navInactive }}" @if(request()->routeIs('courses.*')) aria-current="page" @endif>
                Courses
            </a>

            <div class="mt-4 border-t border-slate-700/80 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link nav-logout-button {{ $navBase }} {{ $navInactive }} w-full text-left">
                        Logout
                    </button>
                </form>
            </div>
        @endauth

        @guest
            <a href="{{ route('register') }}" class="nav-link {{ $navBase }} {{ request()->routeIs('register') ? $navActive : $navInactive }}" @if(request()->routeIs('register')) aria-current="page" @endif>
                Register
            </a>
            <a href="{{ route('login') }}" class="nav-link {{ $navBase }} {{ request()->routeIs('login') ? $navActive : $navInactive }}" @if(request()->routeIs('login')) aria-current="page" @endif>
                Login
            </a>
        @endguest
    </nav>

    <div class="sidebar-footer border-t border-slate-700/80 px-6 py-4 text-xs leading-5 text-slate-400">
        6CS056 Advanced Full Stack Development<br>
        Workshop 6
    </div>
</aside>
