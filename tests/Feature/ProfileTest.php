<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_details_and_password_can_be_changed(): void
    {
        $user = User::factory()->female()->create();
        $this->actingAs($user);

        $this->get('/profile')->assertOk();

        $this->put('/profile', ['name' => 'Amina J', 'email' => 'new@example.com', 'gender' => 'female', 'currency' => 'KES'])
            ->assertSessionHasNoErrors();
        $this->assertSame('KES', $user->fresh()->currency);

        $this->put('/profile/password', ['current_password' => 'wrong', 'password' => 'new-password', 'password_confirmation' => 'new-password'])
            ->assertSessionHasErrors('current_password');
        $this->put('/profile/password', ['current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password'])
            ->assertSessionHasNoErrors();
    }

    public function test_deleting_the_account_removes_everything(): void
    {
        Storage::fake('local');
        $user = User::factory()->female()->create();
        $this->actingAs($user);
        $this->post('/notes', ['kind' => 'memory', 'title' => 'Hi', 'photos' => [UploadedFile::fake()->image('a.jpg')]]);
        $path = $user->notes()->sole()->photos()->sole()->path;

        $this->delete('/profile', ['delete_password' => 'password'])->assertRedirect('/register');

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertDatabaseCount('notes', 0);
        Storage::disk('local')->assertMissing($path);
    }
}
