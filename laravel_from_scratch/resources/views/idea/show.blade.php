<x-layout.layout :title="$idea->title">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('idea.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Ideas</a>

            {{-- TODO: add confirmation before deleting --}}
            <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded bg-red-600 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-red-500">Delete</button>
            </form>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 space-y-4">
            <div class="flex items-center gap-3">
                <x-idea.status-label :status="$idea->status->value">{{ $idea->status->label() }}</x-idea.status-label>
                <span class="text-xs text-gray-500">{{ $idea->created_at->diffForHumans() }}</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">{{ $idea->title }}</h1>

            @if ($idea->description)
                <p class="text-gray-700 whitespace-pre-line">{{ $idea->description }}</p>
            @endif
        </div>

        @if (!empty($idea->links))
            <div class="rounded-lg border border-gray-200 bg-white p-6 space-y-2">
                <h2 class="text-base font-semibold text-gray-900">Links</h2>
                <ul class="space-y-1.5">
                    @foreach ($idea->links as $link)
                        <li>
                            <a href="{{ $link }}" target="_blank" class="text-sm text-indigo-600 hover:underline break-all">{{ $link }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-layout.layout>
