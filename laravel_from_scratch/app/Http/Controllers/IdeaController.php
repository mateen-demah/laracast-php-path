<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;
use App\IdeaStatus;
use Illuminate\Validation\Rule;

class IdeaController extends Controller
{
    public function index(Request $request) {
        $user = auth()->user();
        $status = $request->query('status');

        $query = $user->ideas()->with('steps');

        if (in_array($status, IdeaStatus::values(), true)) {
            $query->where('status', $status);
        }

        return view('idea.index', [
            'ideas' => $query->latest()->get(),
            'statusCounts' => Idea::statusCounts($user),
        ]);
    }

    public function store(Request $request){
        $attributes = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(IdeaStatus::values())],
            'links' => 'nullable|array',
            'links.*' => 'nullable|url|max:255',
            'steps' => 'nullable|array',
            'steps.*' => 'nullable|string|max:255',
        ]);

        $links = [];
        foreach($attributes['links'] ?? [] as $link){
            if(trim((string) $link) !== ''){
                $links[] = trim($link);
            }
        }

        $idea = auth()->user()->ideas()->create([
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
        abort_if($idea->user_id !== auth()->id(), 403);

        $idea->load('steps');

        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    public function update(Request $request, Idea $idea){
        abort_if($idea->user_id !== auth()->id(), 403);

        $attributes = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(IdeaStatus::values())],
            'links' => 'nullable|array',
            'links.*' => 'nullable|url|max:255',
        ]);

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
        abort_if($idea->user_id !== auth()->id(), 403);

        $idea->delete();

        return redirect('/ideas')->with('success', 'Idea removed.');
    }
}
