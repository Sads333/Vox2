<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Vote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'choice' => ['required', 'in:for,against'],
        ]);

        if ($proposal->status !== 'in_voting') {
            return back()->withErrors(['vote' => 'Esta proposta não está aberta para votação.']);
        }

        if (! $proposal->voting_starts_at || ! $proposal->voting_ends_at
            || now()->lt($proposal->voting_starts_at)
            || now()->gt($proposal->voting_ends_at)) {
            return back()->withErrors(['vote' => 'O período de votação não está aberto.']);
        }

        Vote::updateOrCreate(
            ['proposal_id' => $proposal->id, 'user_id' => $request->user()->id],
            ['choice' => $validated['choice']]
        );

        return back()->with('success', 'Seu voto foi registrado.');
    }

    public function destroy(Request $request, Proposal $proposal): RedirectResponse
    {
        if ($proposal->status !== 'in_voting'
            || ! $proposal->voting_ends_at
            || now()->gt($proposal->voting_ends_at)) {
            return back()->withErrors(['vote' => 'A votação não pode mais ser alterada.']);
        }

        $proposal->votes()
            ->where('user_id', $request->user()->id)
            ->delete();

        return back()->with('success', 'Seu voto foi removido.');
    }
}
