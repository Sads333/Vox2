<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Proposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProposalFollowFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_follow_and_unfollow_a_proposal_without_duplicates(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $proposal = $this->createProposal($student);

        $this->actingAs($student)->get(route('proposals.show', $proposal))
            ->assertOk()
            ->assertSee('Acompanhar');

        $this->actingAs($student)->post(route('proposals.follow', $proposal))
            ->assertSessionHas('success');

        $this->actingAs($student)->get(route('proposals.following'))
            ->assertOk()
            ->assertSee($proposal->title);
        $this->actingAs($student)->post(route('proposals.follow', $proposal))
            ->assertSessionHas('success');

        $this->assertSame(1, $proposal->followers()->whereKey($student->id)->count());

        $this->actingAs($student)->delete(route('proposals.unfollow', $proposal))
            ->assertSessionHas('success');

        $this->assertSame(0, $proposal->followers()->whereKey($student->id)->count());
    }

    public function test_followers_are_notified_when_admin_changes_proposal_status(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $proposal = $this->createProposal($student);
        $proposal->followers()->attach($student->id);

        $this->actingAs($admin)->patch(route('admin.proposals.status', $proposal), [
            'status' => 'approved',
            'administrative_note' => 'Aprovada pela comunidade escolar.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => \App\Notifications\ProposalStatusChanged::class,
        ]);
    }

    private function createProposal(User $author): Proposal
    {
        $category = Category::create([
            'name' => 'Cultura',
            'slug' => 'cultura',
            'active' => true,
        ]);

        return Proposal::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Festival estudantil',
            'description' => 'Criar um festival de talentos dos estudantes.',
            'justification' => 'A escola precisa de mais espaços de expressão.',
            'expected_benefits' => 'Mais integração e participação.',
            'status' => 'awaiting_moderation',
        ]);
    }
}
