<?php

namespace Tests\Feature;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PollFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_moderator_can_create_poll_and_student_can_vote_once(): void
    {
        $moderator = User::factory()->create(['role' => 'moderator']);

        $createResponse = $this->actingAs($moderator)->post(route('polls.store'), [
            'title' => 'Atividade cultural da semana',
            'description' => 'Escolha a próxima atividade.',
            'starts_at' => now()->subHour()->format('Y-m-d H:i'),
            'ends_at' => now()->addDays(3)->format('Y-m-d H:i'),
            'options' => "Teatro\nFeira de livros\nMostra musical",
        ]);

        $poll = Poll::first();
        $this->assertNotNull($poll);
        $createResponse->assertRedirect(route('polls.show', $poll));

        $student = User::factory()->create(['role' => 'student']);
        $option = $poll->options()->first();

        $this->actingAs($student)->post(route('polls.vote', $poll), ['poll_option_id' => $option->id])
            ->assertSessionHas('success');

        $this->assertSame(1, PollVote::where('poll_id', $poll->id)->where('user_id', $student->id)->count());

        $otherOption = $poll->options()->whereKeyNot($option->id)->first();
        $this->actingAs($student)->post(route('polls.vote', $poll), ['poll_option_id' => $otherOption->id])
            ->assertSessionHas('success');

        $this->assertSame(1, PollVote::where('poll_id', $poll->id)->where('user_id', $student->id)->count());
        $this->assertSame($otherOption->id, PollVote::first()->poll_option_id);
    }

    public function test_student_cannot_create_poll(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->get(route('polls.create'))->assertForbidden();
    }

    public function test_admin_can_access_administration(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }
}
