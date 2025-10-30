<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFestResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_name' => ['required', 'string', 'max:255'],
            'team_a_points' => ['required', 'integer', 'min:0'],
            'team_b_points' => ['required', 'integer', 'min:0'],
            'first_place' => ['nullable', 'in:A,B'],
            'second_place' => ['nullable', 'in:A,B'],
            'third_place' => ['nullable', 'in:A,B'],
        ];
    }
}


