<nav class="bg-gray-800 text-white">
    <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="/" class="font-bold text-xl">Idea</a>

        <div class="flex items-center gap-5 text-sm">
            @auth
                <span class="text-gray-300">{{ auth()->user()->name }}</span>
            @else
                <a href="{{ route('register') }}" class="rounded bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-500">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>
