@extends('layouts.app')

@section('title', 'Wealth history')
@section('body-class', 'theme-wealth')

@section('content')
    @php($currency = auth()->user()->currency)
    @php($peak = max(1, ...array_map(fn ($month) => abs($month['net']), $history)))

    <div class="page-heading">
        <div>
            <p class="eyebrow">Just for you</p>
            <h1>💰 Wealth history</h1>
            <p class="muted">Record what you own, save, invest, earn and owe, and watch your net worth grow.</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat stat-green">
            <span>Net worth</span>
            <strong>{{ $currency }} {{ number_format($summary->netWorth()) }}</strong>
            <small class="{{ $changeThisMonth >= 0 ? 'up' : 'down' }}">{{ $changeThisMonth >= 0 ? '▲' : '▼' }} {{ number_format(abs($changeThisMonth)) }} this month</small>
        </div>
        <div class="stat"><span>🏠 What you own</span><strong>{{ $currency }} {{ number_format($summary->owned()) }}</strong><small>Assets, savings and investments</small></div>
        <div class="stat"><span>💳 What you owe</span><strong>{{ $currency }} {{ number_format($summary->total('debt')) }}</strong><small>Debts and loans</small></div>
        <div class="stat"><span>💵 Income this year</span><strong>{{ $currency }} {{ number_format($incomeThisYear) }}</strong><small>{{ now()->year }}</small></div>
    </div>

    <div class="cycle-grid">
        <section class="card">
            <h2>📈 Net worth over 12 months</h2>
            <div class="bar-chart" role="img" aria-label="Net worth at the end of each of the last 12 months">
                @foreach ($history as $month)
                    <div class="bar-col" title="{{ $month['label'] }}: {{ $currency }} {{ number_format($month['net']) }}">
                        <span class="bar {{ $month['net'] < 0 ? 'negative' : '' }}" style="height: {{ max(2, round(abs($month['net']) / $peak * 100)) }}%"></span>
                        <small>{{ $month['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card">
            <h2>＋ Add to your history</h2>
            <form method="post" action="{{ route('wealth.store') }}" class="form-stack">
                @csrf
                @include('wealth.form', ['entry' => null])
                <button class="button button-green button-wide" type="submit">Save</button>
            </form>
        </section>
    </div>

    <section class="card">
        <h2>📜 Your history</h2>
        @forelse ($months as $monthLabel => $entries)
            <h3 class="group-label">{{ $monthLabel }}</h3>
            @foreach ($entries as $entry)
                @php($type = \App\Models\WealthEntry::TYPES[$entry->type])
                <a class="history-row" href="{{ route('wealth.edit', $entry) }}">
                    <span class="type-badge">{{ $type['emoji'] }}</span>
                    <span class="history-text">
                        <strong>{{ $entry->title }}</strong>
                        <small>{{ $type['label'] }} · {{ $entry->recorded_on->format('j M Y') }}{{ $entry->notes ? ' · '.Str::limit($entry->notes, 60) : '' }}</small>
                    </span>
                    <span class="amount {{ $type['sign'] < 0 ? 'down' : 'up' }}">{{ $type['sign'] < 0 ? '−' : '' }}{{ $currency }} {{ number_format((float) $entry->amount) }}</span>
                </a>
            @endforeach
        @empty
            <div class="empty"><span>💰</span><p>Start your wealth history with what you own today.</p></div>
        @endforelse
    </section>
@endsection
