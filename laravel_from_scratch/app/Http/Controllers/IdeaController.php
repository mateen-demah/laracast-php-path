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

        $query = $user->ideas();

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
        ]);

        auth()->user()->ideas()->create([
            'title' => $attributes['title'],
            'description' => $attributes['description'] ?? null,
            'status' => $attributes['status'],
        ]);

        return redirect('/ideas')->with('success', 'Saved!');
    }
}
