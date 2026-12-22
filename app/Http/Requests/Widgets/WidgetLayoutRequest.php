<?php

namespace App\Http\Requests\Widgets;

use App\Models\Widget;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class WidgetLayoutRequest extends FormRequest
{
    /**
     * @return array<string, array<int, Closure|string>>
     */
    public function rules(): array
    {
        return [
            'widgets' => ['required', 'array', 'max:100'],
            'widgets.*' => ['array:id,x,y,w,h', $this->fitsInGrid(...)],
            'widgets.*.id' => ['required', 'integer', 'distinct'],
            'widgets.*.x' => ['required', 'integer', 'min:0'],
            'widgets.*.y' => ['required', 'integer', 'between:0,1000'],
            'widgets.*.w' => ['required', 'integer', 'min:1'],
            'widgets.*.h' => ['required', 'integer', 'between:1,'.Widget::GRID_ROWS],
        ];
    }

    private function fitsInGrid(string $attribute, mixed $position, Closure $fail): void
    {
        if (is_array($position) && (int) ($position['x'] ?? 0) + (int) ($position['w'] ?? 0) > Widget::GRID_COLUMNS) {
            $fail('validation.max.numeric')->translate(['max' => Widget::GRID_COLUMNS]);
        }
    }
}
