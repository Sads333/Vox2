<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Proposal;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_comment_reply_and_report(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $category = Category::create(['name' => 'Convivência', 'slug' => 'convivencia', 'active' => true]);
        $proposal = Proposal::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'title' => 'Espaço de convivência',
            'description' => 'Criar um espaço tranquilo no intervalo.',
            'justification' => 'Melhorar o convívio estudantil.',
            'expected_benefits' => 'Mais interação positiva.',
            'status' => 'awaiting_moderation',
        ]);

        $this->actingAs($student)->post(route('comments.store', $proposal), [
            'body' => 'Essa proposta pode beneficiar toda a escola.',
        ])->assertSessionHas('success');

        $comment = Comment::first();

        $this->actingAs($student)->post(route('comments.store', $proposal), [
            'body' => 'Concordo com a sugestão.',
            'parent_id' => $comment->id,
        ])->assertSessionHas('success');

        $this->actingAs($student)->post(route('comments.report', $comment), [
            'reason' => 'Conteúdo inadequado',
            'details' => 'Precisa ser analisado.',
        ])->assertSessionHas('success');

        $this->assertSame(2, Comment::count());
        $this->assertSame(1, Report::count());
    }

    public function test_moderator_can_hide_comment(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $moderator = User::factory()->create(['role' => 'moderator']);
        $category = Category::create(['name' => 'Cultura', 'slug' => 'cultura', 'active' => true]);
        $proposal = Proposal::create([
            'user_id' => $student->id,
            'category_id' => $category->id,
            'title' => 'Festival de artes',
            'description' => 'Organizar apresentações estudantis.',
            'justification' => 'Valorizar a produção cultural.',
            'expected_benefits' => 'Maior integração.',
            'status' => 'awaiting_moderation',
        ]);
        $comment = $proposal->comments()->create([
            'user_id' => $student->id,
            'body' => 'Comentário para moderação.',
        ]);

        $this->actingAs($moderator)->patch(route('comments.hide', $comment))
            ->assertSessionHas('success');

        $this->assertTrue((bool) $comment->fresh()->hidden);
    }
}
