<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\WealthSummary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WealthTest extends TestCase
{
    use RefreshDatabase;

    public function test_net_worth_adds_what_he_owns_and_subtracts_debts(): void
    {
        $user = User::factory()->male()->create();
        $this->actingAs($user);

        foreach ([
            ['asset', 'Plot', 20000000],
            ['savings', 'Bank', 3000000],
            ['investment', 'Shares', 2000000],
            ['debt', 'Car loan', 5000000],
            ['income', 'Salary', 1500000],
        ] as [$type, $title, $amount]) {
            $this->post('/wealth', ['type' => $type, 'title' => $title, 'amount' => $amount, 'recorded_on' => today()->toDateString()])
                ->assertRedirect('/wealth');
        }

        $summary = new WealthSummary($user);
        $this->assertSame(25000000.0, $summary->owned());
        $this->assertSame(20000000.0, $summary->netWorth());

        $this->get('/wealth')->assertOk()->assertSee('20,000,000')->assertSee('Car loan');
    }

    public function test_history_shows_net_worth_at_the_end_of_each_month(): void
    {
        $user = User::factory()->male()->create();
        $user->wealthEntries()->create(['type' => 'savings', 'title' => 'Start', 'amount' => 1000, 'recorded_on' => today()->subMonths(2)->startOfMonth()]);
        $user->wealthEntries()->create(['type' => 'savings', 'title' => 'More', 'amount' => 500, 'recorded_on' => today()->startOfMonth()]);

        $history = (new WealthSummary($user))->history(3);

        $this->assertSame([1000.0, 1000.0, 1500.0], array_column($history, 'net'));
    }

    public function test_entries_can_be_corrected_and_deleted_only_by_their_owner(): void
    {
        $user = User::factory()->male()->create();
        $entry = $user->wealthEntries()->create(['type' => 'asset', 'title' => 'Car', 'amount' => 100, 'recorded_on' => today()]);

        $this->actingAs(User::factory()->male()->create())
            ->put('/wealth/'.$entry->id, ['type' => 'asset', 'title' => 'Stolen', 'amount' => 1, 'recorded_on' => today()->toDateString()])
            ->assertNotFound();

        $this->actingAs($user)
            ->put('/wealth/'.$entry->id, ['type' => 'asset', 'title' => 'Car (valued)', 'amount' => 90, 'recorded_on' => today()->toDateString()])
            ->assertRedirect('/wealth');
        $this->assertSame('Car (valued)', $entry->fresh()->title);

        $this->delete('/wealth/'.$entry->id)->assertRedirect('/wealth');
        $this->assertModelMissing($entry);
    }
}
