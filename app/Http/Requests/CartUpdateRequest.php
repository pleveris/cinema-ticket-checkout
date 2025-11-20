<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CartUpdateRequest extends FormRequest
{
    public function authorize(): true
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'seats' => ['required', 'array', 'min:1'],
            'seats.*' => ['integer', 'exists:seats,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'schedule_id.required' => 'Schedule is required.',
            'schedule_id.exists' => 'Selected schedule does not exist.',
            'seats.required' => 'Please select at least one seat.',
            'seats.array' => 'Seats must be provided as a list.',
            'seats.*.exists' => 'One of the selected seats does not exist.',
        ];
    }
}
