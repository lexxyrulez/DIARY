<?php

namespace Tests\Feature;

use App\Models\Folder;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->female()->create();
    }

    public function test_every_section_opens(): void
    {
        $this->actingAs($this->user);

        $this->get('/home')->assertOk();
        $this->get('/notes')->assertOk();

        foreach (array_keys(Note::KINDS) as $kind) {
            $this->get("/notes?kind={$kind}")->assertOk();
            $this->get("/notes/create?kind={$kind}")->assertOk();
        }
    }

    public function test_an_unforgettable_moment_is_saved_with_its_date_place_and_mood(): void
    {
        $this->actingAs($this->user)->post('/notes', [
            'kind' => 'moment',
            'title' => 'Graduation day',
            'body' => 'Mum cried, I cried, everybody cried.',
            'date' => '2026-07-10',
            'place' => 'Dar es Salaam',
            'mood' => '🥰',
        ])->assertRedirect();

        $note = Note::sole();
        $this->assertSame('Graduation day', $note->title);
        $this->assertSame('2026-07-10', $note->happened_on->toDateString());
        $this->assertSame('Dar es Salaam', $note->place);
        $this->assertSame('🥰', $note->mood);

        $this->get('/notes/'.$note->id)->assertOk()->assertSee('Graduation day');
        $this->get('/notes?q=cried')->assertOk()->assertSee('Graduation day');
    }

    public function test_autosave_returns_json_and_updates_the_same_note(): void
    {
        $this->actingAs($this->user);

        $response = $this->postJson('/notes', ['kind' => 'note', 'body' => 'First draft'])->assertOk();
        $note = Note::sole();
        $response->assertJson(['id' => $note->id, 'update_url' => route('notes.update', $note)]);

        $this->putJson('/notes/'.$note->id, ['kind' => 'note', 'body' => 'Second draft'])->assertOk();

        $this->assertSame(1, Note::count());
        $this->assertSame('Second draft', $note->fresh()->body);
    }

    public function test_a_todo_list_is_done_when_every_item_is_ticked(): void
    {
        $this->actingAs($this->user);

        $this->post('/notes', [
            'kind' => 'todo',
            'title' => 'Weekend',
            'items' => [['text' => 'Laundry', 'done' => '1'], ['text' => 'Call grandma', 'done' => '0'], ['text' => '']],
        ]);

        $note = Note::sole();
        $this->assertSame(['Laundry', 'Call grandma'], $note->items->pluck('text')->all());
        $this->assertNull($note->completed_at);
        $this->assertSame(50, $note->progressPercent());

        $this->putJson('/notes/'.$note->id, [
            'kind' => 'todo',
            'title' => 'Weekend',
            'items' => [['text' => 'Laundry', 'done' => '1'], ['text' => 'Call grandma', 'done' => '1']],
        ])->assertJson(['just_completed' => true, 'completed' => true]);

        $this->assertNotNull($note->fresh()->completed_at);
    }

    public function test_a_wish_can_come_true(): void
    {
        $this->actingAs($this->user);
        $this->post('/notes', ['kind' => 'wish', 'title' => 'Visit Zanzibar']);
        $note = Note::sole();

        $this->put('/notes/'.$note->id, ['kind' => 'wish', 'title' => 'Visit Zanzibar', 'completed' => '1'])
            ->assertSessionHas('celebrate', true);

        $this->assertNotNull($note->fresh()->completed_at);
    }

    public function test_goal_progress_uses_the_slider_until_it_has_steps(): void
    {
        $this->actingAs($this->user);
        $this->post('/notes', ['kind' => 'goal', 'title' => 'Run 10km', 'progress' => 40, 'date' => '2027-03-01']);

        $goal = Note::sole();
        $this->assertSame(40, $goal->progressPercent());
        $this->assertSame('2027-03-01', $goal->due_on->toDateString());
        $this->assertNull($goal->happened_on);
    }

    public function test_photos_are_private_to_their_owner(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);

        $this->post('/notes', [
            'kind' => 'memory',
            'title' => 'Beach day',
            'photos' => [UploadedFile::fake()->image('beach.jpg', 800, 600)],
        ])->assertRedirect();

        $photo = Note::sole()->photos()->sole();
        Storage::disk('local')->assertExists($photo->path);

        $this->get('/photos/'.$photo->id)->assertOk();

        $this->actingAs(User::factory()->create())->get('/photos/'.$photo->id)->assertNotFound();

        $this->actingAs($this->user)->delete('/photos/'.$photo->id)->assertRedirect();
        Storage::disk('local')->assertMissing($photo->path);
    }

    public function test_nobody_can_open_or_change_another_persons_entries(): void
    {
        $note = $this->user->notes()->create(['kind' => 'note', 'title' => 'Secret']);
        $stranger = User::factory()->create();

        $this->actingAs($stranger);
        $this->get('/notes/'.$note->id)->assertNotFound();
        $this->put('/notes/'.$note->id, ['kind' => 'note', 'title' => 'Hacked'])->assertNotFound();
        $this->delete('/notes/'.$note->id)->assertNotFound();
        $this->get('/notes')->assertDontSee('Secret');

        $this->assertSame('Secret', $note->fresh()->title);
    }

    public function test_notes_can_be_organised_in_folders_and_pinned(): void
    {
        $this->actingAs($this->user);

        $this->post('/folders', ['name' => 'Travel', 'emoji' => '✈️']);
        $folder = Folder::sole();

        $this->post('/notes', ['kind' => 'experience', 'title' => 'First flight', 'folder_id' => $folder->id]);
        $note = Note::sole();
        $this->assertSame($folder->id, $note->folder_id);

        $this->patch('/notes/'.$note->id.'/pin');
        $this->assertTrue($note->fresh()->is_pinned);
        $this->get('/notes?pinned=1')->assertSee('First flight');

        $this->delete('/folders/'.$folder->id);
        $this->assertModelMissing($folder);
        $this->assertNull($note->fresh()->folder_id);
    }

    public function test_a_note_cannot_be_put_in_someone_elses_folder(): void
    {
        $otherFolder = User::factory()->create()->folders()->create(['name' => 'Theirs']);

        $this->actingAs($this->user)
            ->post('/notes', ['kind' => 'note', 'title' => 'Mine', 'folder_id' => $otherFolder->id])
            ->assertSessionHasErrors('folder_id');
    }

    public function test_deleting_a_note_removes_its_photos(): void
    {
        Storage::fake('local');
        $this->actingAs($this->user);
        $this->post('/notes', ['kind' => 'memory', 'title' => 'Old', 'photos' => [UploadedFile::fake()->image('a.jpg')]]);
        $note = Note::sole();
        $path = $note->photos()->sole()->path;

        $this->delete('/notes/'.$note->id)->assertRedirect();

        $this->assertModelMissing($note);
        Storage::disk('local')->assertMissing($path);
    }
}
