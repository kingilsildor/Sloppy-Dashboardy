<?php

namespace App\Models;

use App\Enums\WidgetType;
use Database\Factories\WidgetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int|null $user_id
 * @property WidgetType $type
 * @property int $x
 * @property int $y
 * @property int $w
 * @property int $h
 * @property array<string, mixed> $settings
 */
#[Fillable(['type', 'x', 'y', 'w', 'h', 'settings'])]
class Widget extends Model
{
    /** @use HasFactory<WidgetFactory> */
    use HasFactory;

    public const int GRID_COLUMNS = 12;

    public const int GRID_ROWS = 6;

    public function overlaps(int $x, int $y, int $w, int $h): bool
    {
        return $x < $this->x + $this->w
            && $x + $w > $this->x
            && $y < $this->y + $this->h
            && $y + $h > $this->y;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => WidgetType::class,
            'settings' => 'array',
        ];
    }
}
