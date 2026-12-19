<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_choosing_a_gender(): void
    {
        $this->post('/register', [
            'name' => 'Amina',
            'email' => 'amina@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertSessionHasErrors('gender');

        $this->assertGuest();
    }

    public function test_a_woman_gets_the_cycle_tracker_and_not_wealth(): void
    {
        $this->post('/register', [
            'name' => 'Amina',
            'email' => 'amina@example.com',
            'gender' => 'female',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect('/home');

        $this->assertAuthenticated();
        $this->assertSame('female', User::first()->gender);

        $this->get('/home')->assertOk()->assertSee('My cycle')->assertDontSee('Wealth history');
        $this->get('/cycle')->assertOk();
        $this->get('/wealth')->assertNotFound();
    }

    public function test_a_man_gets_wealth_history_and_not_the_cycle_tracker(): void
    {
        $this->post('/register', [
            'name' => 'Juma',
            'email' => 'juma@example.com',
            'gender' => 'male',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect('/home');

        $this->get('/home')->assertOk()->assertSee('Wealth history')->assertDontSee('My cycle');
        $this->get('/wealth')->assertOk();
        $this->get('/cycle')->assertNotFound();
    }

    public function test_people_can_sign_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'amina@example.com']);

        $this->post('/login', ['email' => 'amina@example.com', 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');

        $this->post('/login', ['email' => 'amina@example.com', 'password' => 'password'])
            ->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
