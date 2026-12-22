<?php

namespace App\Http\Requests;

use App\Models\Alarm;
use Illuminate\Foundation\Http\FormRequest;

class AlarmRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:50'],
            'time' => ['required', 'date_format:H:i'],
            'weekdays' => ['present', 'array'],
            'weekdays.*' => ['integer', 'distinct', 'between:1,7'],
            'is_enabled' => ['required', 'boolean'],
        ];
    }

    public function saveTo(Alarm $alarm): void
    {
        $alarm->fill([
            'title' => $this->input('title'),
            'time' => $this->string('time')->toString(),
            'weekdays' => array_map(intval(...), $this->array('weekdays')),
            'is_enabled' => $this->boolean('is_enabled'),
        ]);
        $alarm->schedule();
        $alarm->save();
    }
}
