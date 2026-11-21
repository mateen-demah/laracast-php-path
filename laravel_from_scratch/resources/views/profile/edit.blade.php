<x-layout.layout title="Profile">
    <div class="max-w-lg mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Edit Profile</h1>
        <p class="text-sm text-gray-600 mb-5">Update your name, email, or password.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="bg-white p-5 rounded border space-y-3">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="border p-2 w-full rounded text-sm">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="border p-2 w-full rounded text-sm">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t pt-4 mt-4 space-y-3">
                <p class="text-xs text-gray-500">Leave blank to keep your current passsword.</p>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" id="password" name="password" class="border p-2 w-full rounded text-sm">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="border p-2 w-full rounded text-sm">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-500">Save Profile</button>
            </div>
        </form>
    </div>
</x-layout.layout>
