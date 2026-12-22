<?php

namespace App\Models;

use App\Enums\WidgetType;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return HasMany<Widget, $this>
     */
    public function widgets(): HasMany
    {
        return $this->hasMany(Widget::class);
    }

    public function addWidget(WidgetType $type): Widget
    {
        ['w' => $w, 'h' => $h] = $type->size();

        return $this->widgets()->create([
            'type' => $type,
            ...$this->firstFreeSpot($w, $h),
            'w' => $w,
            'h' => $h,
            'settings' => $type->defaultSettings(),
        ]);
    }

    /**
     * @return array{x: int, y: int}
     */
    private function firstFreeSpot(int $w, int $h): array
    {
        $widgets = $this->widgets()->get();

        for ($y = 0; ; $y++) {
            for ($x = 0; $x + $w <= Widget::GRID_COLUMNS; $x++) {
                if (! $widgets->contains(fn (Widget $widget) => $widget->overlaps($x, $y, $w, $h))) {
                    return ['x' => $x, 'y' => $y];
                }
            }
        }
    }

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
        ];
    }
}
