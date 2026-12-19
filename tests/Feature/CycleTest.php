<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CycleForecast;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_period_can_be_logged_with_symptoms(): void
    {
        $user = User::factory()->female()->create();

        $this->actingAs($user)->post('/cycle', [
            'started_on' => today()->subDays(3)->toDateString(),
            'flow' => 'heavy',
            'symptoms' => ['cramps', 'fatigue'],
            'mood' => '😴',
        ])->assertRedirect('/cycle');

        $log = $user->cycleLogs()->sole();
        $this->assertSame(['cramps', 'fatigue'], $log->symptoms);

        $this->get('/cycle')->assertOk()->assertSee('Cramps')->assertSee('Day 4');
    }

    public function test_future_and_duplicate_start_dates_are_refused(): void
    {
        $user = User::factory()->female()->create();
        $this->actingAs($user);

        $this->post('/cycle', ['started_on' => today()->addDay()->toDateString(), 'flow' => 'light'])
            ->assertSessionHasErrors('started_on');

        $this->post('/cycle', ['started_on' => today()->toDateString(), 'flow' => 'light']);
        $this->post('/cycle', ['started_on' => today()->toDateString(), 'flow' => 'light'])
            ->assertSessionHasErrors('started_on');
    }

    public function test_predictions_use_her_settings_until_there_is_history(): void
    {
        $today = CarbonImmutable::parse('2026-12-20');
        $user = User::factory()->female()->create(['cycle_length' => 30, 'period_length' => 4]);
        $user->cycleLogs()->create(['started_on' => '2026-12-10', 'flow' => 'medium']);

        $forecast = new CycleForecast($user, $today);

        $this->assertSame(30, $forecast->cycleLength);
        $this->assertSame('2027-01-09', $forecast->nextStart()->toDateString());
        $this->assertSame(11, $forecast->cycleDay());
        $this->assertSame(20, $forecast->daysUntilNext());
        $this->assertSame('2026-12-26', $forecast->ovulationDay()->toDateString());
        $this->assertSame('period', $forecast->dayStatus(CarbonImmutable::parse('2026-12-13')));
        $this->assertNull($forecast->dayStatus(CarbonImmutable::parse('2026-12-14')));
        $this->assertSame('ovulation', $forecast->dayStatus(CarbonImmutable::parse('2026-12-26')));
        $this->assertSame('fertile', $forecast->dayStatus(CarbonImmutable::parse('2026-12-22')));
        $this->assertSame('predicted', $forecast->dayStatus(CarbonImmutable::parse('2027-01-09')));
        $this->assertSame('Follicular phase', $forecast->phase());
        $this->assertSame('Fertile window', (new CycleForecast($user, CarbonImmutable::parse('2026-12-23')))->phase());
    }

    public function test_predictions_learn_from_her_own_cycles(): void
    {
        $user = User::factory()->female()->create(['cycle_length' => 28]);
        $user->cycleLogs()->create(['started_on' => '2026-10-01', 'ended_on' => '2026-10-06', 'flow' => 'medium']);
        $user->cycleLogs()->create(['started_on' => '2026-11-02', 'ended_on' => '2026-11-07', 'flow' => 'medium']);
        $user->cycleLogs()->create(['started_on' => '2026-12-04', 'ended_on' => '2026-12-09', 'flow' => 'medium']);

        $forecast = new CycleForecast($user, CarbonImmutable::parse('2026-12-20'));

        $this->assertSame(32, $forecast->cycleLength);
        $this->assertSame(6, $forecast->periodLength);
        $this->assertSame('2027-01-05', $forecast->nextStart()->toDateString());
    }

    public function test_a_late_period_is_shown_as_late(): void
    {
        $user = User::factory()->female()->create(['cycle_length' => 28]);
        $user->cycleLogs()->create(['started_on' => '2026-11-10', 'ended_on' => '2026-11-14', 'flow' => 'medium']);

        $forecast = new CycleForecast($user, CarbonImmutable::parse('2026-12-20'));

        $this->assertSame(-12, $forecast->daysUntilNext());
        $this->assertSame('Period is late', $forecast->phase());
    }

    public function test_she_cannot_edit_another_womans_log(): void
    {
        $owner = User::factory()->female()->create();
        $log = $owner->cycleLogs()->create(['started_on' => '2026-12-01', 'flow' => 'light']);

        $this->actingAs(User::factory()->female()->create())
            ->get('/cycle/'.$log->id.'/edit')
            ->assertNotFound();
    }
}
