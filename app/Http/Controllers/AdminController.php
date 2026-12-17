<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Proposal;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ProposalStatusChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $this->ensureAdmin($request);
        return view('admin.dashboard', [
            'userCount' => User::count(),
            'proposalCount' => Proposal::count(),
            'reportCount' => Report::where('status', 'pending')->count(),
            'recentReports' => Report::with(['reporter', 'comment', 'proposal'])->latest()->limit(10)->get(),
        ]);
    }

    public function proposals(Request $request): View
    {
        $this->ensureAdmin($request);
        return view('admin.proposals', ['proposals' => Proposal::with('category', 'author')->latest()->paginate(20)]);
    }

    public function updateProposalStatus(Request $request, Proposal $proposal): RedirectResponse
    {
        $this->ensureAdmin($request);
        $validated = $request->validate([
            'status' => ['required', 'in:awaiting_moderation,in_voting,in_analysis,approved,implementing,completed,rejected'],
            'administrative_note' => ['nullable', 'string', 'max:3000'],
            'voting_starts_at' => ['nullable', 'date'],
            'voting_ends_at' => ['nullable', 'date', 'after:voting_starts_at'],
        ]);

        $oldStatus = $proposal->status;
        $proposal->update($validated);

        $proposal->statusHistories()->create([
            'changed_by' => $request->user()->id,
            'from_status' => $oldStatus,
            'to_status' => $validated['status'],
            'note' => $validated['administrative_note'] ?? 'Situação administrativa atualizada.',
        ]);

        if ($oldStatus !== $validated['status']) {
            $followers = $proposal->followers()
                ->where('users.id', '!=', $request->user()->id)
                ->get();

            Notification::send($followers, new ProposalStatusChanged($proposal, $oldStatus));
        }

        return back()->with('success', 'Situação da proposta atualizada.');
    }

    public function resolveReport(Request $request, Report $report): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'status' => ['required', 'in:resolved,rejected'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Denúncia analisada.');
    }

    public function users(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.users', [
            'users' => User::orderBy('name')->paginate(20),
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'role' => ['required', 'in:student,moderator,admin'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Permissão do usuário atualizada.');
    }

    public function categories(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('admin.categories', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:300'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => str($validated['name'])->slug(),
            'description' => $validated['description'] ?? null,
            'active' => true,
        ]);

        return back()->with('success', 'Categoria criada.');
    }

    private function ensureAdmin(Request $request): void
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }
    }
}
