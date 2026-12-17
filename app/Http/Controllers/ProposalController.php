<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProposalRequest;
use App\Models\Category;
use App\Models\Proposal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProposalController extends Controller
{
    public function index(Request $request): View
    {
        $proposals = Proposal::query()
            ->with(['category', 'author', 'votes'])
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->string('sort')->toString() === 'popular', function ($query) {
                $query->withCount('votes')->orderByDesc('votes_count');
            }, fn ($query) => $query->latest())
            ->paginate(12)
            ->withQueryString();

        return view('proposals.index', [
            'proposals' => $proposals,
            'categories' => Category::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function following(Request $request): View
    {
        $proposals = $request->user()->followedProposals()
            ->with(['category', 'author', 'votes'])
            ->latest('proposal_follows.created_at')
            ->paginate(12);

        return view('proposals.following', compact('proposals'));
    }

    public function create(): View
    {
        $this->authorize('create', Proposal::class);

        return view('proposals.create', [
            'categories' => Category::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProposalRequest $request): RedirectResponse
    {
        $this->authorize('create', Proposal::class);

        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        $validated['anonymous'] = $request->boolean('anonymous');
        $validated['status'] = 'awaiting_moderation';

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('proposals', 'public');
        }

        $isFirstProposal = ! $request->user()->proposals()->exists();
        $proposal = Proposal::create($validated);

        if ($isFirstProposal) {
            $request->user()->increment('experience', 25);
            $achievement = \App\Models\Achievement::where('slug', 'primeira-proposta')->first();
            if ($achievement) {
                $request->user()->achievements()->syncWithoutDetaching([$achievement->id]);
            }
        }

        $proposal->statusHistories()->create([
            'changed_by' => $request->user()->id,
            'to_status' => 'awaiting_moderation',
            'note' => 'Proposta enviada para moderação.',
        ]);

        return redirect()->route('proposals.show', $proposal)
            ->with('success', 'Proposta publicada e enviada para moderação.');
    }

    public function show(Proposal $proposal): View
    {
        $proposal->load([
            'category', 'author', 'votes.user', 'statusHistories.changer',
            'comments.author', 'comments.replies.author', 'comments.reports',
        ])->loadCount('followers');

        $isFollowing = $proposal->followers()
            ->whereKey(auth()->id())
            ->exists();

        return view('proposals.show', compact('proposal', 'isFollowing'));
    }

    public function edit(Proposal $proposal): View
    {
        $this->authorize('update', $proposal);

        return view('proposals.edit', [
            'proposal' => $proposal,
            'categories' => Category::where('active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(StoreProposalRequest $request, Proposal $proposal): RedirectResponse
    {
        $this->authorize('update', $proposal);

        $validated = $request->validated();
        $validated['anonymous'] = $request->boolean('anonymous');

        if ($request->hasFile('image')) {
            if ($proposal->image) {
                Storage::disk('public')->delete($proposal->image);
            }
            $validated['image'] = $request->file('image')->store('proposals', 'public');
        }

        $proposal->update($validated);

        return redirect()->route('proposals.show', $proposal)
            ->with('success', 'Proposta atualizada.');
    }

    public function destroy(Proposal $proposal): RedirectResponse
    {
        $this->authorize('delete', $proposal);

        if ($proposal->image) {
            Storage::disk('public')->delete($proposal->image);
        }

        $proposal->delete();

        return redirect()->route('proposals.index')
            ->with('success', 'Proposta excluída.');
    }
}
