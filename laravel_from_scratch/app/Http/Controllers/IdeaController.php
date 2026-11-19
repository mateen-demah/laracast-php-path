<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;
use App\IdeaStatus;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use App\Actions\CreateIdea;
use App\Actions\UpdateIdea;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class IdeaController extends Controller
{
    public function index(Request $request) {
        $user = auth()->user();
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $query = $user->ideas()->with('steps');

        if (in_array($status, IdeaStatus::values(), true)) {
            $query->where('status', $status);
        }

        if($search !== ''){
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        # TODO: add pagination later if this gets long
        $ideas = $query->latest()->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'statusCounts' => Idea::statusCounts($user),
            'search' => $search,
        ]);
    }

    public function store(StoreIdeaRequest $request, CreateIdea $action){
        $action->handle($request->user(), $request->safe()->all());

        return redirect('/ideas')->with('success', 'Saved!');
    }

    public function show(Idea $idea){
        Gate::authorize('workWith', $idea);

        $idea->load('steps');

        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    public function update(UpdateIdeaRequest $request, Idea $idea, UpdateIdea $action){
        Gate::authorize('workWith', $idea);

        $action->handle($idea, $request->safe()->all());

        return redirect("/ideas/{$idea->id}")->with('success', 'Changes saved.');
    }

    public function destroy(Idea $idea) {
        Gate::authorize('workWith', $idea);

        if ($idea->image_path) {
            Storage::disk('public')->delete($idea->image_path);
        }

        $idea->delete();

        return redirect('/ideas')->with('success', 'Idea removed.');
    }
}
