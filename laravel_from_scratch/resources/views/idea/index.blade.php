<x-layout.layout title="Ideas">
    {{-- alpine toggles the create form without needing a seperate page --}}
    <div x-data="{ showCreate: {{ $errors->any() ? 'true' : 'false' }} }">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Ideas</h1>
                <p class="mt-1 text-sm text-gray-600">Keep track of ideas and next setps.</p>
            </div>

            <button @click="showCreate = !showCreate" type="button" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 cursor-pointer">
                + New Idea
            </button>
        </div>

        <div x-show="showCreate" class="mb-6 rounded border bg-white p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold">New Idea</h2>
                <button type="button" @click="showCreate = false" class="text-gray-500 hover:text-gray-800 text-sm">Close</button>
            </div>

            <form
                x-data="{
                    newLink: '',
                    links: [],
                    newStep: '',
                    steps: []
                }"
                method="POST"
                action="{{ route('idea.store') }}"
                enctype="multipart/form-data"
                class="space-y-4"
            >
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="What's the idea?" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="create-status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select id="create-status" name="status" class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
                        @foreach (\App\IdeaStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'pending') === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Add notes..." class="w-full rounded border border-gray-300 p-2 text-sm">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                    <input type="file" name="image" id="image" accept="image/*" class="text-sm text-gray-600">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Steps</label>

                    <template x-for="(step, i) in steps" :key="i">
                        <div class="flex gap-2">
                            <input name="steps[]" x-model="steps[i]" class="w-full rounded border border-gray-300 px-3 py-1.5 text-sm" readonly>
                            <button type="button" @click="steps.splice(i, 1)" class="rounded border border-gray-300 px-2.5 text-gray-600">x</button>
                        </div>
                    </template>

                    <div class="flex gap-2">
                        <input type="text" x-model="newStep" placeholder="Add a step..." class="flex-1 rounded border border-gray-300 px-3 py-1.5 text-sm">
                        <button type="button" @click="if(newStep.trim()){ steps.push(newStep.trim()); newStep = ''; }" class="rounded border border-gray-300 px-3 text-sm text-gray-700">Add</button>
                    </div>
                </div>

                {{-- links get saved as a json array on the idea model --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Links</label>

                    <template x-for="(link, i) in links" :key="i">
                        <div class="flex gap-2">
                            <input name="links[]" x-model="links[i]" class="w-full rounded border border-gray-300 px-3 py-1.5 text-sm" readonly>
                            <button type="button" @click="links.splice(i, 1)" class="rounded border border-gray-300 px-2.5 text-gray-600">x</button>
                        </div>
                    </template>

                    <div class="flex gap-2">
                        <input type="url" x-model="newLink" placeholder="https://example.com" class="flex-1 rounded border border-gray-300 px-3 py-1.5 text-sm">
                        <button type="button" @click="if(newLink.trim()){ links.push(newLink.trim()); newLink = ''; }" class="rounded border border-gray-300 px-3 text-sm text-gray-700">Add</button>
                    </div>
                    @error('links.*')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCreate = false" class="rounded border border-gray-300 px-4 py-2 text-sm text-gray-700">Cancel</button>
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save</button>
                </div>
            </form>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ $search ? route('idea.index', ['q' => $search]) : route('idea.index') }}" class="rounded px-3 py-1.5 text-sm {{ request()->filled('status') ? 'border border-gray-300 bg-white text-gray-700' : 'bg-gray-800 text-white' }}">
                    All ({{ $statusCounts->get('all') }})
                </a>

                @foreach (\App\IdeaStatus::cases() as $status)
                    <a href="{{ route('idea.index', $search ? ['status' => $status->value, 'q' => $search] : ['status' => $status->value]) }}" class="rounded px-3 py-1.5 text-sm {{ request('status') === $status->value ? 'bg-gray-800 text-white' : 'border border-gray-300 bg-white text-gray-700' }}">
                        {{ $status->label() }} ({{ $statusCounts->get($status->value) }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('idea.index') }}">
                @if (request()->filled('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Search ideas..." class="rounded border border-gray-300 bg-white px-3 py-1.5 text-sm w-52">
            </form>
        </div>

        <div class="mt-6 grid md:grid-cols-2 gap-4">
            @forelse ($ideas as $idea)
                <a href="{{ route('idea.show', $idea) }}" class="rounded border bg-white p-5 hover:border-gray-400 flex flex-col justify-between">
                    <div>
                        @if ($idea->image_path)
                            <img src="{{ asset('storage/' . $idea->image_path) }}" alt="" class="w-full h-40 object-cover rounded mb-3">
                        @endif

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

                    <div class="mt-4 pt-3 border-t flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $idea->created_at->diffForHumans() }}</span>

                        @if ($idea->steps->isNotEmpty())
                            <span>{{ $idea->steps->where('completed', true)->count() }}/{{ $idea->steps->count() }} steps</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="md:col-span-2 rounded border border-dashed border-gray-300 bg-white p-8 text-center text-sm text-gray-500">
                    No ideas yet.
                </div>
            @endforelse
        </div>
    </div>
</x-layout.layout>
