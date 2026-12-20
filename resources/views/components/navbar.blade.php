<nav class="navbar flex flex-col gap-2 bg-gray-800 px-6 py-3.5 md:flex-row md:items-center md:justify-between">
    <a href="{{ url('/') }}" class="brand text-lg font-bold text-white">Training Institute</a>

    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
        @auth
            <a href="{{ route('students.index') }}"
               class="text-white hover:text-gray-300 {{ request()->routeIs('students.*') ? 'active border-b-2 border-white' : '' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
               class="text-white hover:text-gray-300 {{ request()->routeIs('courses.*') ? 'active border-b-2 border-white' : '' }}">
                Courses
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer text-white hover:text-gray-300">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="text-white hover:text-gray-300 {{ request()->routeIs('register') ? 'active border-b-2 border-white' : '' }}">Register</a>
            <a href="{{ route('login') }}"
               class="text-white hover:text-gray-300 {{ request()->routeIs('login') ? 'active border-b-2 border-white' : '' }}">Login</a>
        @endguest
    </div>
</nav>
