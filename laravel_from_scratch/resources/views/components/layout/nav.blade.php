<nav class="bg-gray-800 text-white">
    <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('idea.index') }}" class="font-bold text-xl">Idea</a>

        <div class="flex items-center gap-5 text-sm">
            @auth
                <a href="{{ route('idea.index') }}" class="{{ request()->routeIs('idea.*') ? 'text-white font-semibold underline underline-offset-4' : 'text-gray-300 hover:text-white' }}">
                    Ideas
                </a>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'text-white font-semibold underline underline-offset-4' : 'text-gray-300 hover:text-white' }}">
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded bg-gray-700 px-3 py-1.5 text-xs text-gray-200 hover:bg-gray-600">
                        Sign Out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">Log In</a>
                <a href="{{ route('register') }}" class="rounded bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-500">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>
