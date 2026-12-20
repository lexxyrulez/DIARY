<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_demo_diaries_can_sign_in_and_every_page_works(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(DemoSeeder::class);

        $this->assertSame(2, User::count());

        $this->post('/login', ['email' => 'amina@demo.test', 'password' => DemoSeeder::PASSWORD])->assertRedirect('/home');
        $this->get('/home')->assertOk()->assertSee('theme-female')->assertSee('On this day');
        $this->get('/cycle')->assertOk()->assertSee('Next period');
        $this->get('/notes?kind=goal')->assertOk()->assertSee('Run a 10 km race');
        $this->post('/logout');

        $this->post('/login', ['email' => 'juma@demo.test', 'password' => DemoSeeder::PASSWORD])->assertRedirect('/home');
        $this->get('/home')->assertOk()->assertSee('theme-male');
        $this->get('/wealth')->assertOk()->assertSee('Plot in Dodoma');
    }
}
