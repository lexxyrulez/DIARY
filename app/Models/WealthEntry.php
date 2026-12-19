<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['type', 'title', 'amount', 'recorded_on', 'notes'])]
class WealthEntry extends Model
{
    /**
     * "sign" says how an entry changes net worth: assets add, debts subtract.
     * Income is a record of earnings and does not change net worth by itself.
     *
     * @var array<string, array{label: string, emoji: string, sign: int}>
     */
    public const TYPES = [
        'asset' => ['label' => 'Asset', 'emoji' => '🏠', 'sign' => 1],
        'savings' => ['label' => 'Savings', 'emoji' => '🏦', 'sign' => 1],
        'investment' => ['label' => 'Investment', 'emoji' => '📈', 'sign' => 1],
        'debt' => ['label' => 'Debt or loan', 'emoji' => '💳', 'sign' => -1],
        'income' => ['label' => 'Income', 'emoji' => '💵', 'sign' => 0],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recorded_on' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
