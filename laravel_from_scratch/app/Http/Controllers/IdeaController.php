<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;
use App\IdeaStatus;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Requests\UpdateIdeaRequest;
use Illuminate\Support\Facades\Gate;

class IdeaController extends Controller
{
    public function index(Request $request) {
        $user = auth()->user();
        $status = $request->query('status');

        $query = $user->ideas()->with('steps');

        if (in_array($status, IdeaStatus::values(), true)) {
            $query->where('status', $status);
        }

        # TODO: add pagination later if this gets long
        $ideas = $query->latest()->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'statusCounts' => Idea::statusCounts($user),
        ]);
    }

    public function store(StoreIdeaRequest $request){
        $attributes = $request->safe()->all();

        $links = [];
        foreach($attributes['links'] ?? [] as $link){
            if(trim((string) $link) !== ''){
                $links[] = trim($link);
            }
        }

        $idea = $request->user()->ideas()->create([
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ]);

        foreach($attributes['steps'] ?? [] as $step){
            $text = trim((string) $step);
            if($text !== ''){
                $idea->steps()->create(['description' => $text]);
            }
        }

        return redirect('/ideas')->with('success', 'Saved!');
    }

    public function show(Idea $idea){
        Gate::authorize('workWith', $idea);

        $idea->load('steps');

        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    public function update(UpdateIdeaRequest $request, Idea $idea){
        Gate::authorize('workWith', $idea);

        $attributes = $request->safe()->all();
        $links = [];
        foreach($attributes['links'] ?? [] as $link){
            if(trim((string) $link) !== ''){
                $links[] = trim($link);
            }
        }

        $idea->update([
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
            'links' => $links,
        ]);

        return redirect("/ideas/{$idea->id}")->with('success', 'Changes saved.');
    }

    public function destroy(Idea $idea) {
        Gate::authorize('workWith', $idea);

        $idea->delete();

        return redirect('/ideas')->with('success', 'Idea removed.');
    }
}
