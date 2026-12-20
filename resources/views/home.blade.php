@extends('layouts.app')

@section('title', 'Today')

@section('content')
    @php($user = auth()->user())

    <section class="hero">
        <div>
            <p class="eyebrow">{{ now()->format('l, j F Y') }}</p>
            <h1>{{ $greeting }}, {{ $user->name }} {{ $user->isFemale() ? '🌷' : '😎' }}</h1>
            <p class="muted">You have written <strong>{{ $totalNotes }}</strong> {{ Str::plural('entry', $totalNotes) }} so far.</p>
        </div>
        <div class="streak" title="Days in a row you wrote something">
            <span class="streak-flame">{{ $streak > 0 ? '🔥' : '🌱' }}</span>
            <strong>{{ $streak }}</strong>
            <small>day {{ Str::plural('streak', $streak) }}</small>
        </div>
    </section>

    <a class="prompt-card" href="{{ route('notes.create', ['kind' => 'note']) }}">
        <span class="prompt-label">💡 Today's prompt</span>
        <strong>{{ $prompt }}</strong>
        <span class="prompt-action">Write about it →</span>
    </a>

    <section class="kind-grid" aria-label="Your diary sections">
        @foreach (\App\Models\Note::KINDS as $key => $info)
            <div class="kind-tile" style="--kind: {{ $info['color'] }}">
                <a class="kind-tile-link" href="{{ route('notes.index', ['kind' => $key]) }}">
                    <span class="kind-emoji">{{ $info['emoji'] }}</span>
                    <span class="kind-name">{{ $info['label'] }}</span>
                    <span class="kind-count">{{ $counts[$key] ?? 0 }}</span>
                </a>
                <a class="kind-add" href="{{ route('notes.create', ['kind' => $key]) }}" aria-label="New {{ Str::lower($info['single']) }}">＋</a>
            </div>
        @endforeach
        @if ($user->isFemale())
            <div class="kind-tile kind-special" style="--kind: #ff5d8f">
                <a class="kind-tile-link" href="{{ route('cycle.index') }}">
                    <span class="kind-emoji">🌸</span>
                    <span class="kind-name">My cycle</span>
                    <span class="kind-count">{{ $cycle->hasData() ? 'Day '.$cycle->cycleDay() : 'Start' }}</span>
                </a>
            </div>
        @else
            <div class="kind-tile kind-special" style="--kind: #1e9e5a">
                <a class="kind-tile-link" href="{{ route('wealth.index') }}">
                    <span class="kind-emoji">💰</span>
                    <span class="kind-name">Wealth history</span>
                    <span class="kind-count">{{ $wealth->entries->count() }}</span>
                </a>
            </div>
        @endif
    </section>

    <div class="home-grid">
        <div class="home-main">
            @if ($onThisDay->isNotEmpty())
                <section class="card card-glow">
                    <h2>🕰️ On this day</h2>
                    <div class="memory-strip">
                        @foreach ($onThisDay as $memory)
                            <a class="memory-chip" href="{{ route('notes.edit', $memory) }}">
                                @if ($memory->photos->isNotEmpty())
                                    <img src="{{ route('photos.show', $memory->photos->first()) }}" alt="" loading="lazy">
                                @endif
                                @php($yearsAgo = (int) $memory->happened_on->diffInYears(today()))
                                <span><strong>{{ $yearsAgo }} {{ Str::plural('year', $yearsAgo) }} ago</strong>{{ $memory->displayTitle() }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($randomMemory)
                @php($photo = $randomMemory->photos->first())
                <a class="card memory-feature" href="{{ route('notes.edit', $randomMemory) }}">
                    <img src="{{ route('photos.show', $photo) }}" alt="" loading="lazy">
                    <span class="memory-caption">
                        <small>{{ $randomMemory->kindInfo()['emoji'] }} Remember this?</small>
                        <strong>{{ $randomMemory->displayTitle() }}</strong>
                        @if ($randomMemory->happened_on)<small>{{ $randomMemory->happened_on->format('j M Y') }}</small>@endif
                    </span>
                </a>
            @endif

            <section class="card">
                <div class="card-heading">
                    <h2>🕘 Recently written</h2>
                    <a class="text-link" href="{{ route('notes.index') }}">See all</a>
                </div>
                @forelse ($recent as $entry)
                    @include('notes.row', ['entry' => $entry, 'active' => false])
                @empty
                    <div class="empty">
                        <span>📔</span>
                        <p>Your diary is empty. Tap <strong>＋</strong> to write your first entry!</p>
                    </div>
                @endforelse
            </section>
        </div>

        <aside class="home-side">
            @if ($cycle)
                <a class="card cycle-mini" href="{{ route('cycle.index') }}">
                    <h2>🌸 My cycle</h2>
                    @if ($cycle->hasData())
                        @php($daysLeft = $cycle->daysUntilNext())
                        <p class="big-number">{{ $daysLeft >= 0 ? $daysLeft : abs($daysLeft) }}</p>
                        <p class="muted">{{ $daysLeft > 0 ? 'days until your next period' : ($daysLeft === 0 ? 'Your period may start today' : 'days late') }}</p>
                        <p class="pill">{{ $cycle->phase() }} · day {{ $cycle->cycleDay() }}</p>
                    @else
                        <p class="muted">Log your last period to see predictions.</p>
                    @endif
                </a>
            @endif

            @if ($wealth)
                <a class="card wealth-mini" href="{{ route('wealth.index') }}">
                    <h2>💰 Net worth</h2>
                    <p class="big-number">{{ $user->currency }} {{ number_format($wealth->netWorth()) }}</p>
                    <p class="muted">{{ $wealth->entries->count() }} {{ Str::plural('entry', $wealth->entries->count()) }} in your wealth history</p>
                </a>
            @endif

            <section class="card trophies">
                <h2>🏆 Your wins</h2>
                <div class="trophy-row">
                    <span><strong>{{ $goalsDone }}</strong>goals achieved</span>
                    <span><strong>{{ $wishesTrue }}</strong>wishes came true</span>
                    <span><strong>{{ $promisesKept }}</strong>promises kept</span>
                    <span><strong>{{ $photoCount }}</strong>photos kept</span>
                </div>
            </section>

            <section class="card">
                <div class="card-heading"><h2>📅 Coming up</h2><a class="text-link" href="{{ route('notes.create', ['kind' => 'event']) }}">＋ Add</a></div>
                @forelse ($upcoming as $event)
                    <a class="event-row" href="{{ route('notes.edit', $event) }}">
                        <span class="date-badge"><small>{{ $event->happened_on->format('M') }}</small>{{ $event->happened_on->format('j') }}</span>
                        <span><strong>{{ $event->displayTitle() }}</strong><small>@php($daysAway = (int) today()->diffInDays($event->happened_on))
                            {{ match (true) { $daysAway === 0 => 'Today!', $daysAway === 1 => 'Tomorrow', default => 'In '.$daysAway.' days' } }}{{ $event->place ? ' · '.$event->place : '' }}</small></span>
                    </a>
                @empty
                    <p class="muted">No upcoming events.</p>
                @endforelse
            </section>

            <section class="card">
                <div class="card-heading"><h2>🤝 Promises to keep</h2><a class="text-link" href="{{ route('notes.create', ['kind' => 'promise']) }}">＋ Add</a></div>
                @forelse ($promises as $promise)
                    <a class="event-row" href="{{ route('notes.edit', $promise) }}">
                        <span class="type-badge promise-badge">🤝</span>
                        <span>
                            <strong>{{ $promise->displayTitle() }}</strong>
                            <small class="{{ $promise->isOverdue() ? 'overdue-text' : '' }}">
                                {{ $promise->promised_to ? 'To '.$promise->promised_to : 'To myself' }}@if ($promise->due_on) · {{ $promise->isOverdue() ? 'was due '.$promise->due_on->format('j M') : 'by '.$promise->due_on->format('j M') }}@endif
                            </small>
                        </span>
                    </a>
                @empty
                    <p class="muted">Make a promise to yourself or someone you love, and keep it.</p>
                @endforelse
            </section>

            <section class="card">
                <div class="card-heading"><h2>🎯 Goals in progress</h2><a class="text-link" href="{{ route('notes.create', ['kind' => 'goal']) }}">＋ Add</a></div>
                @forelse ($goals as $goal)
                    <a class="goal-row" href="{{ route('notes.edit', $goal) }}">
                        <span class="goal-line"><strong>{{ $goal->displayTitle() }}</strong><span>{{ $goal->progressPercent() }}%</span></span>
                        <span class="progress"><span style="width: {{ $goal->progressPercent() }}%"></span></span>
                    </a>
                @empty
                    <p class="muted">Set a goal and watch yourself grow.</p>
                @endforelse
            </section>

            @if ($todos->isNotEmpty())
                <section class="card">
                    <h2>✅ To do</h2>
                    @foreach ($todos as $todo)
                        <a class="goal-row" href="{{ route('notes.edit', $todo) }}">
                            <span class="goal-line"><strong>{{ $todo->displayTitle() }}</strong><span>{{ $todo->items->where('is_done', true)->count() }}/{{ $todo->items->count() }}</span></span>
                            <span class="progress progress-blue"><span style="width: {{ $todo->progressPercent() }}%"></span></span>
                        </a>
                    @endforeach
                </section>
            @endif
        </aside>
    </div>
@endsection
