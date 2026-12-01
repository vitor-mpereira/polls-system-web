<?php

namespace Tests\Feature;

use App\Models\Poll;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PollWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_vote_shows_results_and_hides_the_ballot_after_voting(): void
    {
        $poll = $this->poll();
        $answer = $poll->answers()->create(['answer' => 'Sim']);
        $poll->answers()->create(['answer' => 'Não']);

        $this->get(route('polls.index'))->assertOk()->assertSee($poll->question);
        $this->get(route('polls.show', $poll))->assertOk()->assertSee('Registrar voto');
        $this->from(route('polls.show', $poll))->post(route('polls.vote'), [
            'poll_id' => $poll->id,
            'answer_id' => $answer->id,
        ])->assertRedirect(route('polls.show', $poll));

        $this->get(route('polls.show', $poll))->assertOk()
            ->assertSee('Voto registrado com sucesso!')
            ->assertSee('100%')
            ->assertDontSee('Registrar voto');
    }

    public function test_vote_requires_an_answer_from_the_same_poll(): void
    {
        $poll = $this->poll();
        $answer = $this->poll()->answers()->create(['answer' => 'Sim']);

        $this->postJson(route('polls.vote'), ['poll_id' => $poll->id, 'answer_id' => $answer->id])
            ->assertUnprocessable()->assertJsonValidationErrors('answer_id');
        $this->assertDatabaseCount('poll_votes', 0);
    }

    public function test_admin_can_create_and_verify_a_poll_with_two_options(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.polls.create'))
            ->assertOk()->assertSee('Adicionar opção');

        $this->post(route('admin.polls.store'), ['question' => 'Qual opção?', 'answers' => ['Sim', 'Não']])
            ->assertRedirect(route('admin.dashboard'));
        $poll = Poll::query()->firstOrFail();

        $this->get(route('admin.dashboard'))->assertOk()->assertSee($poll->question);
        $this->patch(route('admin.polls.verify', $poll))->assertRedirect();
        $this->assertTrue((bool) $poll->refresh()->is_verified);
    }

    public function test_regular_user_cannot_delete_a_poll(): void
    {
        $poll = $this->poll();
        $this->actingAs(User::factory()->create())->delete(route('polls.destroy', $poll))
            ->assertRedirect(route('polls.index'))->assertSessionHas('error');
        $this->assertModelExists($poll);
    }

    private function poll(): Poll
    {
        return Poll::create(['question' => 'Qual opção você prefere?', 'user_id' => User::factory()->create()->id]);
    }
}
