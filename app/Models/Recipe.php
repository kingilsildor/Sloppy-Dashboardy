<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property int|null $servings
 * @property int|null $minutes
 * @property string $ingredients
 * @property string $steps
 */
#[Fillable(['name', 'servings', 'minutes', 'ingredients', 'steps'])]
class Recipe extends Model
{
    /**
     * @return list<string>
     */
    public function ingredientLines(): array
    {
        return $this->lines($this->ingredients);
    }

    /**
     * @return list<string>
     */
    public function stepLines(): array
    {
        return $this->lines($this->steps);
    }

    /**
     * @return list<string>
     */
    private function lines(string $text): array
    {
        return array_values(array_filter(array_map(trim(...), explode("\n", $text)), fn (string $line) => $line !== ''));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'servings' => 'integer',
            'minutes' => 'integer',
        ];
    }
}
