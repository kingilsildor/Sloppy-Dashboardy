<?php

namespace App\Http\Requests\Widgets;

use App\Enums\WidgetType;
use App\Models\Widget;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class WidgetStoreRequest extends FormRequest
{
    /**
     * @return array<string, array<int, ValidationRule|Enum|string>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(WidgetType::class)],
            'screen' => ['integer', 'between:0,'.(Widget::MAX_SCREENS - 1)],
        ];
    }
}
