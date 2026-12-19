@php($symptoms = old('symptoms', $log?->symptoms ?? []))
<div class="form-row">
    <label>First day<input type="date" name="started_on" value="{{ old('started_on', $log?->started_on?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" required></label>
    <label>Last day <small>(if over)</small><input type="date" name="ended_on" value="{{ old('ended_on', $log?->ended_on?->format('Y-m-d')) }}"></label>
</div>
<fieldset class="chip-set">
    <legend>Flow</legend>
    @foreach (\App\Models\CycleLog::FLOWS as $value => $label)
        <label class="chip"><input type="radio" name="flow" value="{{ $value }}" @checked(old('flow', $log?->flow ?? 'medium') === $value)><span>{{ $label }}</span></label>
    @endforeach
</fieldset>
<fieldset class="chip-set">
    <legend>Symptoms</legend>
    @foreach (\App\Models\CycleLog::SYMPTOMS as $value => $label)
        <label class="chip"><input type="checkbox" name="symptoms[]" value="{{ $value }}" @checked(in_array($value, $symptoms, true))><span>{{ $label }}</span></label>
    @endforeach
</fieldset>
<fieldset class="chip-set">
    <legend>Mood</legend>
    @foreach (\App\Models\Note::MOODS as $emoji => $label)
        <label class="chip chip-emoji" title="{{ $label }}"><input type="radio" name="mood" value="{{ $emoji }}" @checked(old('mood', $log?->mood) === $emoji)><span>{{ $emoji }}</span></label>
    @endforeach
</fieldset>
<label>Notes<textarea name="notes" rows="2" maxlength="2000" placeholder="Anything else to remember?">{{ old('notes', $log?->notes) }}</textarea></label>
