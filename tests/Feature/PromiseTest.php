<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromiseTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_promise_is_saved_with_who_it_was_made_to_and_its_deadline(): void
    {
        $user = User::factory()->male()->create();

        $this->actingAs($user)->post('/notes', [
            'kind' => 'promise',
            'title' => 'Visit grandma every month',
            'promised_to' => 'Grandma',
            'date' => '2027-01-15',
        ])->assertRedirect();

        $promise = Note::sole();
        $this->assertSame('Grandma', $promise->promised_to);
        $this->assertSame('2027-01-15', $promise->due_on->toDateString());
        $this->assertNull($promise->happened_on);

        $this->get('/notes?kind=promise')->assertOk()->assertSee('Visit grandma every month')->assertSee('To Grandma');
        $this->get('/notes?q=grandma')->assertOk()->assertSee('Visit grandma every month');
        $this->get('/home')->assertOk()->assertSee('Promises to keep')->assertSee('Visit grandma every month');
    }

    public function test_keeping_a_promise_is_celebrated(): void
    {
        $user = User::factory()->female()->create();
        $promise = $user->notes()->create(['kind' => 'promise', 'title' => 'Call Mum on Sundays', 'promised_to' => 'Mum']);

        $this->actingAs($user)
            ->put('/notes/'.$promise->id, ['kind' => 'promise', 'title' => 'Call Mum on Sundays', 'promised_to' => 'Mum', 'completed' => '1'])
            ->assertSessionHas('celebrate', true)
            ->assertSessionHas('status', 'Promise kept! 🤝 You kept your word.');

        $this->assertNotNull($promise->fresh()->completed_at);
    }

    public function test_a_promise_past_its_date_is_marked_overdue_until_kept(): void
    {
        $user = User::factory()->female()->create();
        $promise = $user->notes()->create(['kind' => 'promise', 'title' => 'Sleep early', 'due_on' => today()->subDays(2)]);

        $this->assertTrue($promise->isOverdue());
        $this->actingAs($user)->get('/notes/'.$promise->id)->assertOk()->assertSee('still time to keep it');

        $promise->update(['completed_at' => now()]);
        $this->assertFalse($promise->fresh()->isOverdue());
    }

    public function test_promised_to_is_only_kept_on_promises(): void
    {
        $user = User::factory()->female()->create();

        $this->actingAs($user)->post('/notes', ['kind' => 'note', 'title' => 'Just a note', 'promised_to' => 'Someone']);

        $this->assertNull(Note::sole()->promised_to);
    }
}
