<nav class="bg-pink-600 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-pink-700 {{ request()->routeIs('students.*') ? 'bg-pink-700 text-white' : 'text-pink-100' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-pink-700 {{ request()->routeIs('courses.*') ? 'bg-pink-700 text-white' : 'text-pink-100' }}">
                    Courses
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-pink-100 hover:bg-pink-700 hover:text-white">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-pink-700 {{ request()->routeIs('register') ? 'bg-pink-700 text-white' : 'text-pink-100' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium hover:bg-pink-700 {{ request()->routeIs('login') ? 'bg-pink-700 text-white' : 'text-pink-100' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
