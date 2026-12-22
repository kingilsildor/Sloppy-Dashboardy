<?php

namespace App\Models;

use App\Concerns\BelongsToProfile;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property int|null $target_points
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable|null $reached_at
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'title', 'target_points', 'starts_at', 'reached_at'])]
class Goal extends Model
{
    use BelongsToProfile;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_points' => 'integer',
            'starts_at' => 'immutable_datetime',
            'reached_at' => 'immutable_datetime',
        ];
    }
}
