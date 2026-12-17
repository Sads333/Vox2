<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request, Comment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:100'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        $alreadyReported = $comment->reports()
            ->where('reporter_id', $request->user()->id)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyReported) {
            return back()->withErrors(['report' => 'Você já denunciou este comentário.']);
        }

        $comment->reports()->create([
            'reporter_id' => $request->user()->id,
            'comment_id' => $comment->id,
            'proposal_id' => $comment->proposal_id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Denúncia enviada para moderação.');
    }
}
