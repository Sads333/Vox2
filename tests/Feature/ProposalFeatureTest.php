<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Proposal;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProposalFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_and_anonymize_a_proposal(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $category = Category::create(['name' => 'Tecnologia', 'slug' => 'tecnologia', 'active' => true]);

        $response = $this->actingAs($student)->post(route('proposals.store'), [
            'title' => 'Mais computadores na biblioteca',
            'description' => 'Adicionar computadores para pesquisa escolar.',
            'category_id' => $category->id,
            'justification' => 'A biblioteca precisa atender mais alunos.',
            'expected_benefits' => 'Mais acesso à tecnologia e pesquisa.',
            'anonymous' => '1',
        ]);

        $proposal = Proposal::first();
        $this->assertNotNull($proposal);
        $response->assertRedirect(route('proposals.show', $proposal));
        $this->assertTrue((bool) $proposal->anonymous);
        $this->assertSame('awaiting_moderation', $proposal->status);
    }

    public function test_vote_is_unique_and_can_be_changed(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $category = Category::create(['name' => 'Educação', 'slug' => 'educacao', 'active' => true]);
        $proposal = Proposal::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'title' => 'Novo laboratório',
            'description' => 'Laboratório para atividades práticas.',
            'justification' => 'Ampliar a experiência científica.',
            'expected_benefits' => 'Mais aulas práticas.',
            'status' => 'in_voting',
            'voting_starts_at' => now()->subHour(),
            'voting_ends_at' => now()->addDay(),
        ]);

        $this->actingAs($student)->post(route('proposals.vote', $proposal), ['choice' => 'for'])->assertSessionHas('success');
        $this->actingAs($student)->post(route('proposals.vote', $proposal), ['choice' => 'against'])->assertSessionHas('success');

        $this->assertSame(1, Vote::where('proposal_id', $proposal->id)->where('user_id', $student->id)->count());
        $this->assertSame('against', Vote::first()->choice);
    }

    public function test_student_cannot_vote_outside_period(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $category = Category::create(['name' => 'Esportes', 'slug' => 'esportes', 'active' => true]);
        $proposal = Proposal::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'title' => 'Quadra coberta',
            'description' => 'Cobrir a quadra para uso em dias de chuva.',
            'justification' => 'Permitir aulas independentemente do tempo.',
            'expected_benefits' => 'Mais prática esportiva.',
            'status' => 'in_voting',
            'voting_starts_at' => now()->subDays(2),
            'voting_ends_at' => now()->subDay(),
        ]);

        $this->actingAs($student)->post(route('proposals.vote', $proposal), ['choice' => 'for'])
            ->assertSessionHasErrors('vote');
        $this->assertDatabaseCount('votes', 0);
    }
}
