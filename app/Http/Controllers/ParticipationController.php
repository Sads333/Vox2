<?php

namespace App\Http\Controllers;

use App\Models\BudgetProject;
use App\Models\BudgetVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipationController extends Controller
{
    public function notifications(Request $request): View
    {
        return view('participation.notifications', [
            'notifications' => $request->user()->notifications()->latest()->paginate(20),
        ]);
    }

    public function markNotificationRead(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->findOrFail($notification);
        $item->markAsRead();

        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Todas as notificações foram marcadas como lidas.');
    }

    public function achievements(Request $request): View
    {
        $user = $request->user()->load('achievements');

        return view('participation.achievements', [
            'achievements' => $user->achievements,
            'experience' => $user->experience,
        ]);
    }

    public function budget(Request $request): View
    {
        $projects = BudgetProject::withCount('votes')
            ->where('active', true)
            ->orderBy('estimated_cost')
            ->get();

        $myVotes = $request->user()->budgetVotes()->pluck('budget_project_id');

        return view('participation.budget', [
            'projects' => $projects,
            'myVotes' => $myVotes,
            'availableBudget' => 15000,
        ]);
    }

    public function voteBudget(Request $request, BudgetProject $project): RedirectResponse
    {
        if (! $project->active) {
            return back()->withErrors(['budget' => 'Este projeto não está disponível para votação.']);
        }

        $existingVote = BudgetVote::where('user_id', $request->user()->id)
            ->where('budget_project_id', $project->id)
            ->exists();

        BudgetVote::firstOrCreate([
            'user_id' => $request->user()->id,
            'budget_project_id' => $project->id,
        ]);

        if (! $existingVote) {
            $request->user()->increment('experience', 5);
        }

        return back()->with('success', 'Seu voto no orçamento fictício foi registrado.');
    }
}
