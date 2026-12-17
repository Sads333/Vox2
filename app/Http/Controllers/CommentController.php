<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
            'parent_id' => ['nullable', 'integer', 'exists:comments,id'],
        ]);

        if (! empty($validated['parent_id'])) {
            $parent = Comment::findOrFail($validated['parent_id']);
            if ($parent->proposal_id !== $proposal->id) {
                abort(422, 'Comentário inválido.');
            }
        }

        $proposal->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => strip_tags($validated['body']),
        ]);

        return back()->with('success', 'Comentário publicado.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== $request->user()->id && ! in_array($request->user()->role, ['moderator', 'admin'], true)) {
            abort(403);
        }

        $validated = $request->validate(['body' => ['required', 'string', 'min:2', 'max:2000']]);
        $comment->update(['body' => strip_tags($validated['body'])]);

        return back()->with('success', 'Comentário atualizado.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== $request->user()->id && ! in_array($request->user()->role, ['moderator', 'admin'], true)) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Comentário removido.');
    }

    public function hide(Request $request, Comment $comment): RedirectResponse
    {
        if (! in_array($request->user()->role, ['moderator', 'admin'], true)) {
            abort(403);
        }

        $comment->update(['hidden' => ! $comment->hidden]);

        return back()->with('success', $comment->hidden ? 'Comentário ocultado.' : 'Comentário restaurado.');
    }
}
