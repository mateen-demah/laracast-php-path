<x-layout.layout title="Ideas">
    <div>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Ideas</h1>
            <p class="mt-1 text-sm text-gray-600">Keep track of ideas and next setps.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route('idea.index') }}" class="rounded px-3 py-1.5 text-sm {{ request()->filled('status') ? 'border border-gray-300 bg-white text-gray-700' : 'bg-gray-800 text-white' }}">
                All ({{ $statusCounts->get('all') }})
            </a>

            @foreach (\App\IdeaStatus::cases() as $status)
                <a href="{{ route('idea.index', ['status' => $status->value]) }}" class="rounded px-3 py-1.5 text-sm {{ request('status') === $status->value ? 'bg-gray-800 text-white' : 'border border-gray-300 bg-white text-gray-700' }}">
                    {{ $status->label() }} ({{ $statusCounts->get($status->value) }})
                </a>
            @endforeach
        </div>

        <form method="POST" action="{{ route('idea.store') }}" class="bg-white p-4 border rounded mb-6 space-y-3">
            @csrf
            <h2 class="font-semibold">New Idea</h2>
            <div>
                <label for="title" class="block text-sm font-medium mb-1">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full border rounded px-3 py-1.5 text-sm">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <input type="hidden" name="status" value="pending">
            <div>
                <label for="description" class="block text-sm font-medium mb-1">Description</label>
                <textarea id="description" name="description" rows="3" class="w-full border rounded p-2 text-sm">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm">Save</button>
        </form>

        <div class="grid md:grid-cols-2 gap-4">
            @forelse ($ideas as $idea)
                <div class="rounded border bg-white p-5 flex flex-col justify-between">
                    <div>
                        <h3 class="text-gray-900 text-lg font-semibold">{{ $idea->title }}</h3>
                        <div class="mt-2">
                            <x-idea.status-label :status="$idea->status->value">
                                {{ $idea->status->label() }}
                            </x-idea.status-label>
                        </div>
                        @if ($idea->description)
                            <p class="mt-3 text-sm text-gray-600 line-clamp-3">{{ $idea->description }}</p>
                        @endif
                    </div>
                    <div class="mt-4 pt-3 border-t text-xs text-gray-500">
                        <span>{{ $idea->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 rounded border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500">
                    No ideas yet.
                </div>
            @endforelse
        </div>
    </div>
</x-layout.layout>
