<?php

namespace App\Http\Requests\Tasks;

use App\Enums\TaskAssignment;
use App\Enums\TaskRecurrence;
use App\Enums\TaskWeight;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class TaskRequest extends FormRequest
{
    /**
     * @return array<string, array<int, ValidationRule|Enum|string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'recurrence' => ['required', Rule::enum(TaskRecurrence::class)],
            'interval_days' => ['exclude_unless:recurrence,interval', 'required', 'integer', 'between:2,365'],
            'due_on' => ['required', 'date_format:Y-m-d'],
            'weight' => ['required', Rule::enum(TaskWeight::class)],
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'assignment' => ['required', Rule::enum(TaskAssignment::class)],
            'assigned_user_id' => ['exclude_unless:assignment,person', 'required', 'integer', 'exists:users,id'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function taskAttributes(): array
    {
        return [
            'interval_days' => null,
            'assigned_user_id' => null,
            'room_id' => null,
            ...$this->validated(),
        ];
    }
}
