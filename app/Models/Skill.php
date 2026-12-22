<?php

namespace App\Models;

use App\Concerns\BelongsToProfile;
use App\Support\SkillLevel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'name'])]
class Skill extends Model
{
    use BelongsToProfile;

    public function practicedMinutes(): int
    {
        return (int) $this->practices()->sum('minutes');
    }

    public function practice(User $performer, int $minutes): SkillLevel
    {
        $this->practices()->create([
            'user_id' => $performer->id,
            'user_name' => $performer->name,
            'minutes' => $minutes,
            'practiced_at' => now(),
        ]);

        return SkillLevel::fromMinutes($this->practicedMinutes());
    }

    /**
     * @return HasMany<SkillPractice, $this>
     */
    public function practices(): HasMany
    {
        return $this->hasMany(SkillPractice::class);
    }
}
