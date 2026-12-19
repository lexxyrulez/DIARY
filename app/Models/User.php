<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'gender', 'currency', 'cycle_length', 'period_length', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const GENDERS = ['female' => 'Female', 'male' => 'Male'];

    /**
     * Same defaults as the database, so a brand-new account works before it is reloaded.
     *
     * @var array<string, mixed>
     */
    protected $attributes = ['currency' => 'TZS', 'cycle_length' => 28, 'period_length' => 5];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'cycle_length' => 'integer',
            'period_length' => 'integer',
        ];
    }

    public function isFemale(): bool
    {
        return $this->gender === 'female';
    }

    public function isMale(): bool
    {
        return $this->gender === 'male';
    }

    /** @return HasMany<Note, $this> */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /** @return HasMany<Folder, $this> */
    public function folders(): HasMany
    {
        return $this->hasMany(Folder::class);
    }

    /** @return HasMany<CycleLog, $this> */
    public function cycleLogs(): HasMany
    {
        return $this->hasMany(CycleLog::class);
    }

    /** @return HasMany<WealthEntry, $this> */
    public function wealthEntries(): HasMany
    {
        return $this->hasMany(WealthEntry::class);
    }
}
