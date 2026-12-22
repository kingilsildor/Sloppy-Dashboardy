<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $skill_id
 * @property int|null $user_id
 * @property string $user_name
 * @property int $minutes
 * @property CarbonImmutable $practiced_at
 * @property-read Skill $skill
 */
#[Fillable(['user_id', 'user_name', 'minutes', 'practiced_at'])]
class SkillPractice extends Model
{
    public $timestamps = false;

    /**
     * @return BelongsTo<Skill, $this>
     */
    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skill::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'minutes' => 'integer',
            'practiced_at' => 'immutable_datetime',
        ];
    }
}
