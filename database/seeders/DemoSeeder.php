<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Two ready-filled diaries for trying the app: one woman's and one man's.
 * Both use the password "demo1234". Delete them once real people use the app.
 */
class DemoSeeder extends Seeder
{
    public const PASSWORD = 'demo1234';

    public function run(): void
    {
        $today = CarbonImmutable::today();

        $amina = $this->demoUser('Amina', 'amina@demo.test', 'female');
        $this->fillDiary($amina, $today, 'Graduation day', 'Mum cried, I cried, everybody cried. Best day ever!');
        $this->fillCycle($amina, $today);

        $juma = $this->demoUser('Juma', 'juma@demo.test', 'male');
        $this->fillDiary($juma, $today, 'Climbed Kilimanjaro', 'Reached Uhuru Peak at sunrise. Legs gone, heart full.');
        $this->fillWealth($juma, $today);
    }

    private function demoUser(string $name, string $email, string $gender): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists) {
            $user->notes()->delete();
            $user->folders()->delete();
            $user->cycleLogs()->delete();
            $user->wealthEntries()->delete();
        }

        $user->fill(['name' => $name, 'gender' => $gender, 'currency' => 'TZS', 'password' => self::PASSWORD]);
        $user->save();

        return $user;
    }

    private function fillDiary(User $user, CarbonImmutable $today, string $momentTitle, string $momentBody): void
    {
        $family = $user->folders()->create(['name' => 'Family', 'emoji' => '👨‍👩‍👧']);

        $this->note($user, $today, 0, [
            'kind' => 'note', 'title' => 'Welcome to my diary', 'is_pinned' => true,
            'body' => "This is my private place.\nEverything here is only for me.",
        ]);

        $this->note($user, $today, 2, [
            'kind' => 'moment', 'title' => $momentTitle, 'body' => $momentBody,
            'mood' => '🥰', 'place' => 'Arusha', 'happened_on' => $today->subYear(),
        ]);

        $this->note($user, $today, 1, [
            'kind' => 'experience', 'title' => 'First time trying sushi', 'mood' => '🤩',
            'body' => 'Did not expect to love it this much. The wasabi was a surprise!', 'place' => 'Masaki', 'happened_on' => $today->subDays(6),
        ]);

        $this->note($user, $today, 3, [
            'kind' => 'memory', 'title' => 'Grandma\'s kitchen', 'folder_id' => $family->id, 'mood' => '😌',
            'body' => 'The smell of chapati every Sunday morning, and her stories about the old days.', 'happened_on' => $today->subYears(12),
        ]);

        $this->note($user, $today, 0, [
            'kind' => 'event', 'title' => 'Sister\'s wedding', 'folder_id' => $family->id,
            'body' => 'Buy the gift and collect the outfit from the tailor.', 'place' => 'Dodoma', 'happened_on' => $today->addDays(9),
        ]);

        $this->note($user, $today, 4, ['kind' => 'event', 'title' => 'Dentist', 'place' => 'City clinic', 'happened_on' => $today->addDays(2)]);

        $this->note($user, $today, 5, ['kind' => 'wish', 'title' => 'Visit Zanzibar', 'body' => 'Stone Town, spice farm and the beach at Nungwi.']);
        $this->note($user, $today, 20, ['kind' => 'wish', 'title' => 'Own a good camera', 'completed_at' => $today->subDays(10)]);

        $todo = $this->note($user, $today, 0, ['kind' => 'todo', 'title' => 'This weekend', 'due_on' => $today->addDays(2)]);
        $todo->items()->createMany([
            ['text' => 'Laundry', 'is_done' => true, 'position' => 0],
            ['text' => 'Call grandma', 'is_done' => false, 'position' => 1],
            ['text' => 'Market for vegetables', 'is_done' => false, 'position' => 2],
        ]);

        $goal = $this->note($user, $today, 1, [
            'kind' => 'goal', 'title' => 'Run a 10 km race', 'due_on' => $today->addMonths(3),
            'body' => 'For my health and to prove to myself that I can.',
        ]);
        $goal->items()->createMany([
            ['text' => 'Run 3 km without stopping', 'is_done' => true, 'position' => 0],
            ['text' => 'Run 5 km', 'is_done' => true, 'position' => 1],
            ['text' => 'Run 8 km', 'is_done' => false, 'position' => 2],
            ['text' => 'Sign up for the race', 'is_done' => false, 'position' => 3],
        ]);

        $this->note($user, $today, 8, ['kind' => 'goal', 'title' => 'Read 12 books this year', 'progress' => 60]);

        $this->note($user, $today, 2, [
            'kind' => 'promise', 'title' => 'Visit grandma every month', 'promised_to' => 'Grandma',
            'body' => 'She asked me at Christmas. I want her to always have something to look forward to.', 'due_on' => $today->addDays(12),
        ]);
        $this->note($user, $today, 6, [
            'kind' => 'promise', 'title' => 'Sleep before 11 pm on weekdays', 'promised_to' => 'Myself', 'due_on' => $today->subDays(3),
        ]);
        $this->note($user, $today, 30, [
            'kind' => 'promise', 'title' => 'Help my brother with his school fees', 'promised_to' => 'My family',
            'due_on' => $today->subDays(14), 'completed_at' => $today->subDays(15),
        ]);

        // One entry a day for the last few days gives a writing streak.
        foreach (range(1, 4) as $daysAgo) {
            $this->note($user, $today, $daysAgo, [
                'kind' => 'note', 'title' => 'Quick thought',
                'body' => ['Grateful for good friends.', 'Long day, but a good one.', 'Tried a new recipe today.', 'Feeling hopeful.'][$daysAgo - 1],
                'mood' => ['😄', '😴', '🤩', '😌'][$daysAgo - 1],
            ]);
        }
    }

    private function fillCycle(User $user, CarbonImmutable $today): void
    {
        foreach ([[88, 5], [58, 6], [29, 5]] as [$daysAgo, $length]) {
            $start = $today->subDays($daysAgo);
            $user->cycleLogs()->create([
                'started_on' => $start,
                'ended_on' => $start->addDays($length - 1),
                'flow' => 'medium',
                'symptoms' => ['cramps', 'fatigue'],
                'mood' => '😴',
            ]);
        }
    }

    private function fillWealth(User $user, CarbonImmutable $today): void
    {
        $user->wealthEntries()->createMany([
            ['type' => 'asset', 'title' => 'Plot in Dodoma', 'amount' => 15000000, 'recorded_on' => $today->subMonths(11)],
            ['type' => 'savings', 'title' => 'Bank savings', 'amount' => 2500000, 'recorded_on' => $today->subMonths(9)],
            ['type' => 'debt', 'title' => 'Motorbike loan', 'amount' => 3000000, 'recorded_on' => $today->subMonths(8)],
            ['type' => 'investment', 'title' => 'UTT fund', 'amount' => 1200000, 'recorded_on' => $today->subMonths(6)],
            ['type' => 'savings', 'title' => 'Bank savings top-up', 'amount' => 1000000, 'recorded_on' => $today->subMonths(3)],
            ['type' => 'asset', 'title' => 'Motorbike', 'amount' => 3500000, 'recorded_on' => $today->subMonths(8)],
            ['type' => 'income', 'title' => 'Salary', 'amount' => 1800000, 'recorded_on' => $today->startOfMonth()],
            ['type' => 'investment', 'title' => 'Shares', 'amount' => 800000, 'recorded_on' => $today->subDays(5)],
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function note(User $user, CarbonImmutable $today, int $daysAgo, array $attributes): Note
    {
        $note = new Note($attributes);
        $note->user()->associate($user);
        $note->created_at = $today->subDays($daysAgo)->setTime(19, 30);
        $note->updated_at = $note->created_at;
        $note->save();

        return $note;
    }
}
