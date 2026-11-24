<x-layout.layout :title="$idea->title">
    <div x-data="{ editing: {{ $errors->editIdea->any() ? 'true' : 'false' }} }" class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('idea.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Ideas</a>

            <div class="flex items-center gap-2">
                <button type="button" @click="editing = !editing" class="rounded border border-gray-300 bg-white px-3.5 py-1.5 text-sm text-gray-700 hover:bg-gray-50">
                    <span x-text="editing ? 'Cancel Edit' : 'Edit'"></span>
                </button>

                {{-- TODO: add confirmation before deleting --}}
                <form method="POST" action="{{ route('idea.destroy', $idea) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded bg-red-600 px-3.5 py-1.5 text-sm font-medium text-white hover:bg-red-500">Delete</button>
                </form>
            </div>
        </div>

        <div x-show="editing" class="rounded border bg-white p-5">
            <h2 class="text-lg font-bold mb-4">Edit Idea</h2>

            <form
                x-data="{
                    newLink: '',
                    links: {{ json_encode($idea->links ?? []) }}
                }"
                method="POST"
                action="{{ route('idea.update', $idea) }}"
                enctype="multipart/form-data"
                class="space-y-4"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="edit-title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" id="edit-title" name="title" value="{{ old('title', $idea->title) }}" required class="block w-full rounded border border-gray-300 px-3 py-2 text-sm">
                    @error('title', 'editIdea')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edit-status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select id="edit-status" name="status" class="block w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm">
                        @foreach (\App\IdeaStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $idea->status->value) === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="edit-description" name="description" rows="4" class="block w-full rounded border border-gray-300 px-3 py-2 text-sm">{{ old('description', $idea->description) }}</textarea>
                    @error('description', 'editIdea')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="edit-image" class="block text-sm font-medium text-gray-700">Featured Image</label>
                    <input type="file" name="image" id="edit-image" accept="image/*" class="text-sm text-gray-600">
                    @if ($idea->image_path)
                        <label class="flex items-center gap-2 text-xs text-gray-600">
                            <input type="checkbox" name="remove_image" value="1">
                            Remove current image
                        </label>
                    @endif
                    @error('image', 'editIdea')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Links</label>

                    <template x-for="(link, i) in links" :key="i">
                        <div class="flex gap-2">
                            <input name="links[]" x-model="links[i]" class="block w-full rounded border border-gray-300 px-3 py-1.5 text-sm" readonly>
                            <button type="button" @click="links.splice(i, 1)" class="rounded border border-gray-300 px-2.5 text-gray-600">x</button>
                        </div>
                    </template>

                    <div class="flex gap-2">
                        <input type="url" x-model="newLink" placeholder="https://example.com" class="flex-1 rounded border border-gray-300 px-3 py-1.5 text-sm">
                        <button type="button" @click="if(newLink.trim()){ links.push(newLink.trim()); newLink = ''; }" class="rounded border border-gray-300 px-3 text-sm text-gray-700">Add</button>
                    </div>
                    @error('links.*', 'editIdea')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editing = false" class="rounded border border-gray-300 px-4 py-2 text-sm text-gray-700">Cancel</button>
                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Save Changes</button>
                </div>
            </form>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 space-y-4">
            @if ($idea->image_path)
                <img src="{{ asset('storage/' . $idea->image_path) }}" alt="" class="w-full max-h-80 object-cover rounded border border-gray-200">
            @endif

            <div class="flex items-center gap-3">
                <x-idea.status-label :status="$idea->status->value">{{ $idea->status->label() }}</x-idea.status-label>
                <span class="text-xs text-gray-500">{{ $idea->created_at->diffForHumans() }}</span>
            </div>

            <h1 class="text-2xl font-bold text-gray-900">{{ $idea->title }}</h1>

            @if ($idea->description)
                <div class="prose max-w-none text-gray-700">
                    {!! $idea->formatted_description !!}
                </div>
            @endif
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 space-y-4">
            <h2 class="text-base font-semibold text-gray-900">Steps</h2>

            <div class="space-y-2">
                @forelse ($idea->steps as $step)
                    <div class="flex items-center justify-between gap-3 rounded border border-gray-200 px-3 py-2">
                        <form method="POST" action="{{ route('step.update', $step) }}" class="flex items-center gap-3 flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-5 w-5 rounded border flex items-center justify-center text-xs cursor-pointer {{ $step->completed ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-gray-300 bg-white' }}">
                                {{ $step->completed ? 'x' : '' }}
                            </button>
                            <span class="text-sm {{ $step->completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                {{ $step->description }}
                            </span>
                        </form>

                        <form method="POST" action="{{ route('step.destroy', $step) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-gray-500 hover:text-red-600 cursor-pointer">Remove</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No steps yet.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('step.store', $idea) }}" class="flex gap-2 pt-2">
                @csrf
                <input type="text" name="description" placeholder="Add a next step..." class="flex-1 rounded border border-gray-300 px-3 py-1.5 text-sm" required>
                <button type="submit" class="rounded bg-indigo-600 px-4 py-1.5 text-sm font-medium text-white hover:bg-indigo-500">Add Step</button>
            </form>
            @error('description')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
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
