@extends('layouts.app')

@section('title', 'My cycle')
@section('body-class', 'theme-cycle')

@section('content')
    @php($user = auth()->user())

    <div class="page-heading">
        <div>
            <p class="eyebrow">Just for you</p>
            <h1>🌸 My cycle</h1>
            <p class="muted">Log your periods and see what to expect next.</p>
        </div>
    </div>

    <div class="cycle-hero">
        <div class="cycle-ring" style="--done: {{ $forecast->hasData() ? min(100, round($forecast->cycleDay() / $forecast->cycleLength * 100)) : 0 }}">
            <div class="cycle-ring-inner">
                @if ($forecast->hasData())
                    @php($daysLeft = $forecast->daysUntilNext())
                    <small>{{ $daysLeft < 0 ? 'Late by' : 'Period in' }}</small>
                    <strong>{{ abs($daysLeft) }}</strong>
                    <small>{{ Str::plural('day', abs($daysLeft)) }}</small>
                @else
                    <small>Log your</small><strong>🩸</strong><small>last period</small>
                @endif
            </div>
        </div>
        <div class="cycle-facts">
            @if ($forecast->hasData())
                @php($fertile = $forecast->fertileWindow())
                <div class="fact"><span>Today</span><strong>Day {{ $forecast->cycleDay() }} · {{ $forecast->phase() }}</strong></div>
                <div class="fact"><span>Next period</span><strong>{{ $forecast->nextStart()->format('D j M') }}</strong></div>
                <div class="fact"><span>Fertile window</span><strong>{{ $fertile[0]->format('j M') }} – {{ $fertile[1]->format('j M') }}</strong></div>
                <div class="fact"><span>Ovulation (estimate)</span><strong>{{ $forecast->ovulationDay()->format('D j M') }}</strong></div>
                <div class="fact"><span>Average cycle</span><strong>{{ $forecast->cycleLength }} days</strong></div>
                <div class="fact"><span>Average period</span><strong>{{ $forecast->periodLength }} days</strong></div>
            @else
                <p class="muted">Once you log a period, you will see your next period date, your fertile window and your cycle day here.</p>
            @endif
        </div>
    </div>

    <div class="cycle-grid">
        <section class="card">
            <div class="calendar-head">
                <a class="icon-button" href="{{ route('cycle.index', ['month' => $month->subMonth()->format('Y-m')]) }}" aria-label="Previous month">‹</a>
                <h2>{{ $month->format('F Y') }}</h2>
                <a class="icon-button" href="{{ route('cycle.index', ['month' => $month->addMonth()->format('Y-m')]) }}" aria-label="Next month">›</a>
            </div>
            <div class="calendar">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dayName)
                    <span class="calendar-dayname">{{ $dayName }}</span>
                @endforeach
                @foreach ($calendar as $week)
                    @foreach ($week as $day)
                        <span class="calendar-day {{ $day['inMonth'] ? '' : 'out' }} {{ $day['status'] ? 'is-'.$day['status'] : '' }} {{ $day['date']->isToday() ? 'is-today' : '' }}">{{ $day['date']->day }}</span>
                    @endforeach
                @endforeach
            </div>
            <div class="legend">
                <span><i class="is-period"></i>Period</span>
                <span><i class="is-predicted"></i>Expected period</span>
                <span><i class="is-fertile"></i>Fertile</span>
                <span><i class="is-ovulation"></i>Ovulation</span>
            </div>
        </section>

        <section class="card">
            <h2>🩸 Log a period</h2>
            <form method="post" action="{{ route('cycle.store') }}" class="form-stack">
                @csrf
                @include('cycle.form', ['log' => null])
                <button class="button button-pink button-wide" type="submit">Save period</button>
            </form>
        </section>
    </div>

    <div class="cycle-grid">
        <section class="card">
            <h2>📖 History</h2>
            @forelse ($forecast->logs->reverse() as $log)
                <div class="history-row">
                    <span class="date-badge date-badge-pink"><small>{{ $log->started_on->format('M') }}</small>{{ $log->started_on->format('j') }}</span>
                    <span class="history-text">
                        <strong>{{ $log->started_on->format('j M Y') }}{{ $log->ended_on ? ' – '.$log->ended_on->format('j M') : ' (ongoing)' }}</strong>
                        <small>
                            {{ \App\Models\CycleLog::FLOWS[$log->flow] }} flow
                            @isset($lengths[$log->id]) · {{ $lengths[$log->id] }}-day cycle @endisset
                            @if ($log->mood) · {{ $log->mood }} @endif
                        </small>
                        @if ($log->symptoms)
                            <span class="symptom-tags">@foreach ($log->symptoms as $symptom)<span>{{ \App\Models\CycleLog::SYMPTOMS[$symptom] ?? $symptom }}</span>@endforeach</span>
                        @endif
                    </span>
                    <a class="text-link" href="{{ route('cycle.edit', $log) }}">Edit</a>
                </div>
            @empty
                <p class="muted">No periods logged yet.</p>
            @endforelse
        </section>

        <section class="card">
            <h2>⚙️ My usual cycle</h2>
            <p class="muted small">Used for predictions until you have logged two or more periods. After that, your own history is used.</p>
            <form method="post" action="{{ route('cycle.settings') }}" class="form-row">
                @csrf @method('PUT')
                <label>Cycle length (days)<input type="number" name="cycle_length" min="15" max="60" value="{{ $user->cycle_length }}" required></label>
                <label>Period length (days)<input type="number" name="period_length" min="1" max="14" value="{{ $user->period_length }}" required></label>
                <button class="button button-quiet" type="submit">Save</button>
            </form>
            <p class="disclaimer">💗 Predictions are estimates based on what you log. They are not medical advice and should not be used as birth control. See a health worker if something feels wrong.</p>
        </section>
    </div>
@endsection
