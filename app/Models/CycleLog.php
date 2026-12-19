<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['started_on', 'ended_on', 'flow', 'symptoms', 'mood', 'notes'])]
class CycleLog extends Model
{
    public const FLOWS = ['spotting' => 'Spotting', 'light' => 'Light', 'medium' => 'Medium', 'heavy' => 'Heavy'];

    public const SYMPTOMS = [
        'cramps' => 'Cramps',
        'headache' => 'Headache',
        'bloating' => 'Bloating',
        'back_pain' => 'Back pain',
        'tender_breasts' => 'Tender breasts',
        'acne' => 'Acne',
        'fatigue' => 'Tiredness',
        'cravings' => 'Cravings',
        'mood_swings' => 'Mood swings',
        'nausea' => 'Nausea',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
            'symptoms' => 'array',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
