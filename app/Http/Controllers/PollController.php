<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PollController extends Controller
{
    public function index(): View
    {
        $polls = Poll::with(['options.votes', 'votes'])->latest()->paginate(12);
        return view('polls.index', compact('polls'));
    }

    public function create(Request $request): View
    {
        $this->ensureManager($request);
        return view('polls.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureManager($request);
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'description' => ['nullable', 'string', 'max:3000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'options' => ['required', 'string'],
        ]);

        $poll = Poll::create([
            'created_by' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
        ]);

        $optionLabels = collect(preg_split('/\r\n|\r|\n/', $validated['options']))
            ->map(fn ($label) => trim($label))
            ->filter()
            ->unique()
            ->take(8)
            ->values();

        if ($optionLabels->count() < 2) {
            abort(422, 'Informe pelo menos duas alternativas.');
        }

        foreach ($optionLabels as $label) {
            $poll->options()->create(['label' => $label]);
        }

        return redirect()->route('polls.show', $poll)->with('success', 'Enquete criada.');
    }

    public function show(Poll $poll): View
    {
        $poll->load(['options.votes', 'votes']);
        $myVote = $poll->votes->firstWhere('user_id', auth()->id());
        return view('polls.show', compact('poll', 'myVote'));
    }

    public function vote(Request $request, Poll $poll): RedirectResponse
    {
        $validated = $request->validate(['poll_option_id' => ['required', 'integer', 'exists:poll_options,id']]);

        if (! $poll->active || now()->lt($poll->starts_at) || now()->gt($poll->ends_at)) {
            return back()->withErrors(['vote' => 'Esta enquete não está aberta.']);
        }

        $option = PollOption::where('poll_id', $poll->id)->findOrFail($validated['poll_option_id']);

        PollVote::updateOrCreate(
            ['poll_id' => $poll->id, 'user_id' => $request->user()->id],
            ['poll_option_id' => $option->id]
        );

        return back()->with('success', 'Seu voto na enquete foi registrado.');
    }

    private function ensureManager(Request $request): void
    {
        if (! in_array($request->user()->role, ['moderator', 'admin'], true)) {
            abort(403);
        }
    }
}
