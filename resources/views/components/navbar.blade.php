<nav class="bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4
                flex flex-col md:flex-row md:items-center
                md:justify-between gap-4">

        <a class="text-xl font-bold tracking-wide"
           href="{{ url('/') }}">
            Training Institute
        </a>

        <div class="flex flex-col md:flex-row md:items-center gap-2">

            @auth

                <a class="px-4 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : '' }}"
                   href="{{ route('students.index') }}">
                    Students
                </a>

                <a class="px-4 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : '' }}"
                   href="{{ route('courses.index') }}">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-full md:w-auto px-4 py-2 border
                                   border-gray-400 rounded-md
                                   hover:bg-white hover:text-gray-900
                                   cursor-pointer">
                        Logout
                    </button>
                </form>

            @endauth

            @guest

                <a class="px-4 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : '' }}"
                   href="{{ route('login') }}">
                    Login
                </a>

                <a class="px-4 py-2 rounded-md hover:bg-gray-700
                   {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : '' }}"
                   href="{{ route('register') }}">
                    Register
                </a>

            @endguest

        </div>
    </div>
</nav>