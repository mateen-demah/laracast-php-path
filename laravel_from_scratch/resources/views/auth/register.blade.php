<x-layout.layout title="Register">
    <div class="max-w-md mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Create an account</h1>

        <form action="/register" method="POST" class="bg-white p-6 rounded shadow space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus class="mt-1 w-full border rounded p-2 text-sm">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full border rounded p-2 text-sm">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required class="mt-1 w-full border rounded p-2 text-sm">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                Sign Up
            </button>
        </form>

        <p class="mt-4 text-sm text-gray-600">
            Already registered? <a href="/login" class="text-indigo-600 underline">Log in</a>
        </p>
    </div>
</x-layout.layout>
