<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\BudgetProject;
use App\Models\BudgetVote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParticipationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_budget_vote_is_unique_and_marks_experience(): void
    {
        $student = User::factory()->create(['role' => 'student', 'experience' => 0]);
        $project = BudgetProject::create([
            'title' => 'Biblioteca',
            'description' => 'Projeto fictício para ampliar acervo.',
            'estimated_cost' => 2000,
            'active' => true,
        ]);

        $this->actingAs($student)
            ->post(route('budget.vote', $project))
            ->assertSessionHas('success');

        $this->actingAs($student)
            ->post(route('budget.vote', $project))
            ->assertSessionHas('success');

        $this->assertSame(1, BudgetVote::where('user_id', $student->id)->where('budget_project_id', $project->id)->count());
        $this->assertSame(5, (int) $student->fresh()->experience);
    }

    public function test_notifications_and_achievements_pages_are_available(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $achievement = Achievement::create([
            'name' => 'Voz Ativa',
            'slug' => 'voz-ativa',
            'description' => 'Participou ativamente das discussões.',
            'icon' => 'message',
        ]);
        $student->achievements()->attach($achievement->id);

        $this->actingAs($student)->get(route('notifications.index'))->assertOk();
        $this->actingAs($student)->get(route('achievements.index'))->assertOk();
        $this->actingAs($student)->get(route('budget.index'))->assertOk();
    }
}
