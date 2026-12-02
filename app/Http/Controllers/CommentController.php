<?php

namespace App\Http\Controllers;
use App\Models\Capital;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
class CommentController extends Controller
{
    public function store(Request $request,Capital $capital): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $capital->comments()->create([
            'body' => $validated['body'],
            'user_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('capitals.show', $capital)
            ->with('success', 'Комментарий добавлен');
    }
}
