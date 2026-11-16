<x-layout.layout title="Ideas">
    <div>
        <h1 class="text-2xl font-bold mb-4">Ideas</h1>

        <div class="mb-6 flex gap-2">
            <a href="/ideas" class="underline text-sm">All ({{ $statusCounts->get('all') }})</a>
            @foreach (\App\IdeaStatus::cases() as $status)
                <a href="/ideas?status={{ $status->value }}" class="underline text-sm">
                    {{ $status->label() }} ({{ $statusCounts->get($status->value) }})
                </a>
            @endforeach
        </div>

        <form method="POST" action="{{ route('idea.store') }}" class="bg-white p-4 border mb-6 space-y-3">
            @csrf
            <h2 class="font-semibold">New Idea</h2>
            <div>
                <label for="title" class="block text-sm font-medium mb-1">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="block w-full border rounded px-3 py-1.5 text-sm">
                @error('title')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <input type="hidden" name="status" value="pending">
            <div>
                <label for="description" class="block text-sm font-medium mb-1">Description</label>
                <textarea id="description" name="description" rows="3" class="block w-full border rounded px-3 py-1.5 text-sm">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm">Save</button>
        </form>

        <ul class="space-y-2">
            @forelse ($ideas as $idea)
                <li class="bg-white p-4 border">
                    <strong>{{ $idea->title }}</strong> ({{ $idea->status->label() }})
                    @if ($idea->description)
                        <p class="text-sm text-gray-600 mt-1">{{ $idea->description }}</p>
                    @endif
                </li>
            @empty
                <li class="text-sm text-gray-500">No ideas yet.</li>
            @endforelse
        </ul>
    </div>
</x-layout.layout>
