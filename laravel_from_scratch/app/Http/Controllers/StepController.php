<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Idea;
use App\Models\Step;
use Illuminate\Support\Facades\Gate;

class StepController extends Controller
{
    public function store(Request $request, Idea $idea){
        Gate::authorize('workWith', $idea);

        $validated = $request->validate([
            'description' => 'required|string|max:255'
        ]);

        $idea->steps()->create([
            'description' => $validated['description'],
            'completed' => false
        ]);

        return back();
    }

    public function update(Step $step){
        Gate::authorize('workWith', $step);

        $step->completed = !$step->completed;
        $step->save();

        return back();
    }

    public function destroy(Step $step){
        Gate::authorize('workWith', $step);

        $step->delete();

        return back();
    }
}
