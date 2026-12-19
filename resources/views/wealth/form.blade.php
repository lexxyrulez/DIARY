<fieldset class="chip-set">
    <legend>Type</legend>
    @foreach (\App\Models\WealthEntry::TYPES as $value => $type)
        <label class="chip"><input type="radio" name="type" value="{{ $value }}" required @checked(old('type', $entry?->type ?? 'asset') === $value)><span>{{ $type['emoji'] }} {{ $type['label'] }}</span></label>
    @endforeach
</fieldset>
<label>What is it?<input type="text" name="title" value="{{ old('title', $entry?->title) }}" maxlength="120" required placeholder="e.g. Plot in Dodoma, Salary, Car loan"></label>
<div class="form-row">
    <label>Amount ({{ auth()->user()->currency }})<input type="number" name="amount" value="{{ old('amount', $entry?->amount) }}" min="0" step="0.01" required inputmode="decimal"></label>
    <label>Date<input type="date" name="recorded_on" value="{{ old('recorded_on', $entry?->recorded_on?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" required></label>
</div>
<label>Notes<textarea name="notes" rows="2" maxlength="2000" placeholder="Optional">{{ old('notes', $entry?->notes) }}</textarea></label>
