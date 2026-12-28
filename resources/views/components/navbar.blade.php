<header class="bg-slate-900 text-white shadow-sm">
    <nav aria-label="Main navigation" class="mx-auto flex w-full max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white transition-colors hover:text-blue-200">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            @guest
                <a href="{{ route('register') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                    'bg-slate-800 text-white' => request()->routeIs('register'),
                    'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('register'),
                ]) @if(request()->routeIs('register')) aria-current="page" @endif>Register</a>
                <a href="{{ route('login') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                    'bg-slate-800 text-white' => request()->routeIs('login'),
                    'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('login'),
                ]) @if(request()->routeIs('login')) aria-current="page" @endif>Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                    'bg-slate-800 text-white' => request()->routeIs('courses.*'),
                    'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('courses.*'),
                ]) @if(request()->routeIs('courses.*')) aria-current="page" @endif>Courses</a>
                <a href="{{ route('students.index') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                    'bg-slate-800 text-white' => request()->routeIs('students.*'),
                    'text-slate-300 hover:bg-slate-800 hover:text-white' => ! request()->routeIs('students.*'),
                ]) @if(request()->routeIs('students.*')) aria-current="page" @endif>Students</a>
                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit" class="rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-300 transition-colors hover:bg-slate-800 hover:text-white">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </nav>
</header>
