<?php

namespace App\Http\Requests\Widgets;

use App\Enums\WidgetType;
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
        ];
    }
}
