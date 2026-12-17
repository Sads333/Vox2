<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProposalFollowController extends Controller
{
    public function store(Request $request, Proposal $proposal): RedirectResponse
    {
        $proposal->followers()->syncWithoutDetaching([$request->user()->id]);

        return back()->with('success', 'Você está acompanhando esta proposta.');
    }

    public function destroy(Request $request, Proposal $proposal): RedirectResponse
    {
        $proposal->followers()->detach($request->user()->id);

        return back()->with('success', 'Você deixou de acompanhar esta proposta.');
    }
}
