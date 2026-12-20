<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use App\Support\CycleForecast;
use App\Support\WealthSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const PROMPTS = [
        'What made you smile today?',
        'Describe a place where you feel completely at peace.',
        'What is something new you would love to try this month?',
        'Who are you grateful for right now, and why?',
        'Write about a time you surprised yourself.',
        'What would your perfect day look like?',
        'What is a small win you had this week?',
        'Which song describes your mood today?',
        'What advice would you give your younger self?',
        'Write about a meal you will never forget.',
        'What is one dream you have never told anyone?',
        'Describe your favourite childhood memory.',
        'What are three things you love about yourself?',
        'Where do you see yourself one year from today?',
        'What did you learn today?',
        'Write a thank-you note to someone who helped you.',
        'What is something you are looking forward to?',
        'Describe the best trip you have ever taken.',
        'What habit would you like to build, and why?',
        'Write about the funniest thing that happened recently.',
        'Who inspires you the most?',
        'What would you do if you knew you could not fail?',
        'Describe today in exactly five words.',
        'What makes your home feel like home?',
        'What is a goal you are proud of reaching?',
        'Write about a friendship that changed your life.',
        'What is something you want to forgive yourself for?',
        'What is the bravest thing you have ever done?',
        'Which moment this year do you want to remember forever?',
        'What does success mean to you?',
        'What are you curious about right now?',
    ];

    public function __invoke(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $today = CarbonImmutable::today();

        $counts = $user->notes()->selectRaw('kind, count(*) as total')->groupBy('kind')->pluck('total', 'kind');

        return view('home', [
            'greeting' => $this->greeting(),
            'prompt' => self::PROMPTS[$today->dayOfYear % count(self::PROMPTS)],
            'counts' => $counts,
            'totalNotes' => (int) $counts->sum(),
            'streak' => $this->streak($user, $today),
            'photoCount' => $user->notes()->join('note_photos', 'note_photos.note_id', '=', 'notes.id')->count(),
            'wishesTrue' => $user->notes()->where('kind', 'wish')->whereNotNull('completed_at')->count(),
            'promisesKept' => $user->notes()->where('kind', 'promise')->whereNotNull('completed_at')->count(),
            'promises' => $user->notes()
                ->where('kind', 'promise')
                ->whereNull('completed_at')
                ->orderByRaw('due_on is null')
                ->orderBy('due_on')
                ->limit(4)
                ->get(),
            'goalsDone' => $user->notes()->where('kind', 'goal')->whereNotNull('completed_at')->count(),
            'onThisDay' => $this->onThisDay($user, $today),
            'randomMemory' => $user->notes()
                ->whereIn('kind', ['moment', 'memory', 'experience'])
                ->whereHas('photos')
                ->with('photos')
                ->inRandomOrder()
                ->first(),
            'upcoming' => $user->notes()
                ->where('kind', 'event')
                ->whereDate('happened_on', '>=', $today)
                ->orderBy('happened_on')
                ->limit(4)
                ->get(),
            'goals' => $user->notes()
                ->where('kind', 'goal')
                ->whereNull('completed_at')
                ->with('items')
                ->latest('updated_at')
                ->limit(4)
                ->get(),
            'todos' => $user->notes()
                ->where('kind', 'todo')
                ->whereNull('completed_at')
                ->with('items')
                ->latest('updated_at')
                ->limit(3)
                ->get(),
            'recent' => $user->notes()->with('photos')->latest('updated_at')->limit(6)->get(),
            'cycle' => $user->isFemale() ? new CycleForecast($user) : null,
            'wealth' => $user->isMale() ? new WealthSummary($user) : null,
        ]);
    }

    private function greeting(): string
    {
        $hour = now()->hour;

        return match (true) {
            $hour < 5 => 'Still awake',
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default => 'Good evening',
        };
    }

    /**
     * Days in a row you wrote something, counting today or, if not yet, yesterday.
     */
    private function streak(User $user, CarbonImmutable $today): int
    {
        $days = $user->notes()
            ->where('created_at', '>=', $today->subDays(400))
            ->pluck('created_at')
            ->map(fn ($createdAt) => CarbonImmutable::parse($createdAt)->toDateString())
            ->unique()
            ->flip();

        $day = $days->has($today->toDateString()) ? $today : $today->subDay();
        $streak = 0;

        while ($days->has($day->toDateString())) {
            $streak++;
            $day = $day->subDay();
        }

        return $streak;
    }

    /**
     * Entries from this date in earlier years.
     *
     * @return Collection<int, Note>
     */
    private function onThisDay(User $user, CarbonImmutable $today)
    {
        return $user->notes()
            ->with('photos')
            ->whereNotNull('happened_on')
            ->whereDate('happened_on', '<', $today->startOfYear())
            ->get()
            ->filter(fn (Note $note) => $note->happened_on->format('m-d') === $today->format('m-d'))
            ->sortByDesc('happened_on')
            ->values();
    }
}
