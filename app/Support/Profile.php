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
        return Widget::query()->forProfile($this);
    }

    public function addWidget(WidgetType $type, int $screen = 0): ?Widget
    {
        ['w' => $w, 'h' => $h] = $type->size();
        $screens = [...range($screen, Widget::MAX_SCREENS - 1), ...range(0, $screen)];

        foreach ($screens as $candidate) {
            if ($spot = $this->firstFreeSpot($candidate, $w, $h)) {
                return Widget::query()->forceCreate([
                    'user_id' => $this->user?->id,
                    'type' => $type,
                    ...$spot,
                    'w' => $w,
                    'h' => $h,
                    'settings' => $type->defaultSettings(),
                ]);
            }
        }

        return null;
    }

    public function moveWidget(Widget $widget, int $screen): bool
    {
        $spot = $this->firstFreeSpot($screen, $widget->w, $widget->h);

        return $spot !== null && $widget->update($spot);
    }

    /**
     * @return array{screen: int, x: int, y: int}|null
     */
    private function firstFreeSpot(int $screen, int $w, int $h): ?array
    {
        $widgets = $this->widgets()->where('screen', $screen)->get();

        for ($y = 0; $y + $h <= Widget::GRID_ROWS; $y++) {
            for ($x = 0; $x + $w <= Widget::GRID_COLUMNS; $x++) {
                if (! $widgets->contains(fn (Widget $widget) => $widget->overlaps($x, $y, $w, $h))) {
                    return ['screen' => $screen, 'x' => $x, 'y' => $y];
                }
            }
        }

        return null;
    }
}
