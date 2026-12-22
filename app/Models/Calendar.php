<?php

namespace App\Models;

use App\Concerns\BelongsToProfile;
use Database\Factories\CalendarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property string $url
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'name', 'url'])]
#[Hidden(['url'])]
class Calendar extends Model
{
    /** @use HasFactory<CalendarFactory> */
    use BelongsToProfile, HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'url' => 'encrypted',
        ];
    }
}
