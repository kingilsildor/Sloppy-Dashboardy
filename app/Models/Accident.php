<?php

namespace App\Models;

use App\Concerns\BelongsToProfile;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property CarbonImmutable $occurred_on
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'occurred_on'])]
class Accident extends Model
{
    use BelongsToProfile;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['occurred_on' => 'immutable_date'];
    }
}
