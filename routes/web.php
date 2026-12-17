<?php

use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Proposal;
use App\Models\User;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParticipationController;
use App\Http\Controllers\ProposalFollowController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'participantCount' => User::count(),
        'proposalCount' => Proposal::count(),
        'votingCount' => Proposal::where('status', 'in_voting')->count(),
        'approvedCount' => Proposal::whereIn('status', ['approved', 'implementing', 'completed'])->count(),
        'completedCount' => Proposal::where('status', 'completed')->count(),
        'categories' => Category::where('active', true)->orderBy('name')->get(),
        'recentProposals' => Proposal::with('category', 'author')
            ->latest()
            ->limit(5)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/proposals/following', [ProposalController::class, 'following'])->name('proposals.following');
    Route::resource('proposals', ProposalController::class);
    Route::post('/proposals/{proposal}/follow', [ProposalFollowController::class, 'store'])->name('proposals.follow');
    Route::delete('/proposals/{proposal}/follow', [ProposalFollowController::class, 'destroy'])->name('proposals.unfollow');
    Route::post('/proposals/{proposal}/vote', [VoteController::class, 'store'])->name('proposals.vote');
    Route::delete('/proposals/{proposal}/vote', [VoteController::class, 'destroy'])->name('proposals.vote.destroy');
    Route::post('/proposals/{proposal}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::patch('/comments/{comment}/hide', [CommentController::class, 'hide'])->name('comments.hide');
    Route::post('/comments/{comment}/reports', [ReportController::class, 'store'])->name('comments.report');

    Route::resource('polls', PollController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->name('polls.vote');

    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/proposals', [AdminController::class, 'proposals'])->name('admin.proposals');
    Route::patch('/admin/proposals/{proposal}/status', [AdminController::class, 'updateProposalStatus'])->name('admin.proposals.status');
    Route::patch('/admin/reports/{report}', [AdminController::class, 'resolveReport'])->name('admin.reports.resolve');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');

    Route::get('/notifications', [ParticipationController::class, 'notifications'])->name('notifications.index');
    Route::patch('/notifications/read-all', [ParticipationController::class, 'markAllNotificationsRead'])->name('notifications.readAll');
    Route::patch('/notifications/{notification}', [ParticipationController::class, 'markNotificationRead'])->name('notifications.read');
    Route::get('/achievements', [ParticipationController::class, 'achievements'])->name('achievements.index');
    Route::get('/budget', [ParticipationController::class, 'budget'])->name('budget.index');
    Route::post('/budget/{project}/vote', [ParticipationController::class, 'voteBudget'])->name('budget.vote');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
