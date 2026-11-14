<x-layout.layout title="Log In">
    <div class="max-w-sm mx-auto mt-12">
        <h1 class="text-2xl font-bold mb-6">Log In</h1>

        <form action="{{ route('login') }}" method="POST" class="bg-white border rounded-md p-5 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border border-gray-300 px-3 py-2 rounded text-sm">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required class="w-full border border-gray-300 px-3 py-2 rounded text-sm">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded text-sm font-medium hover:bg-indigo-500">
                Log In
            </button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            Don't have an account? <a href="{{ route('register') }}" class="text-indigo-600 underline">Register</a>
        </p>
    </div>
</x-layout.layout>
