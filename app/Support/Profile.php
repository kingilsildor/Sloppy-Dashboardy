<?php

namespace App\Support;

use App\Enums\WidgetType;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

final readonly class Profile
{
    private const string SESSION_KEY = 'profile';

    private const string HOUSEHOLD = 'household';

    private function __construct(public ?User $user) {}

    public static function of(User $user): self
    {
        return new self($user);
    }

    public static function household(): self
    {
        return new self(null);
    }

    /**
     * @return Collection<int, self>
     */
    public static function all(): Collection
    {
        return User::query()->orderBy('id')->get()->toBase()->map(self::of(...))->prepend(self::household());
    }

    public static function active(Request $request): self
    {
        $key = $request->session()->get(self::SESSION_KEY);

        return $key === self::HOUSEHOLD
            ? self::household()
            : self::of(User::query()->whereKey($key)->first() ?? $request->user());
    }

    public function activate(Request $request): void
    {
        $request->session()->put(self::SESSION_KEY, $this->user->id ?? self::HOUSEHOLD);
    }

    /**
     * @return array{id: int|null, name: string|null}
     */
    public function summary(): array
    {
        return ['id' => $this->user?->id, 'name' => $this->user?->name];
    }

    /**
     * @return Builder<Widget>
     */
    public function widgets(): Builder
    {
        return Widget::query()->where('user_id', $this->user?->id);
    }

    public function addWidget(WidgetType $type): Widget
    {
        ['w' => $w, 'h' => $h] = $type->size();

        return Widget::query()->forceCreate([
            'user_id' => $this->user?->id,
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
}
