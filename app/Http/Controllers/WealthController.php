<?php

namespace App\Http\Controllers;

use App\Models\WealthEntry;
use App\Support\WealthSummary;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WealthController extends Controller
{
    public function index(Request $request): View
    {
        $summary = new WealthSummary($request->user());
        $today = CarbonImmutable::today();

        return view('wealth.index', [
            'summary' => $summary,
            'history' => $summary->history(),
            'incomeThisYear' => $summary->incomeBetween($today->startOfYear(), $today->endOfYear()),
            'changeThisMonth' => $summary->netWorth() - $summary->netWorth($today->startOfMonth()->subDay()),
            'months' => $summary->entries->groupBy(fn (WealthEntry $entry) => $entry->recorded_on->format('F Y')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->wealthEntries()->create($this->validated($request));

        return redirect()->route('wealth.index')->with('status', 'Added to your wealth history. 💰');
    }

    public function edit(WealthEntry $wealthEntry): View
    {
        $this->ensureOwns($wealthEntry);

        return view('wealth.edit', ['entry' => $wealthEntry]);
    }

    public function update(Request $request, WealthEntry $wealthEntry): RedirectResponse
    {
        $this->ensureOwns($wealthEntry);
        $wealthEntry->update($this->validated($request));

        return redirect()->route('wealth.index')->with('status', 'Entry updated.');
    }

    public function destroy(WealthEntry $wealthEntry): RedirectResponse
    {
        $this->ensureOwns($wealthEntry);
        $wealthEntry->delete();

        return redirect()->route('wealth.index')->with('status', 'Entry deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(WealthEntry::TYPES))],
            'title' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'recorded_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
