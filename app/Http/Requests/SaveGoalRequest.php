<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveGoalRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'target_cents' => ['required', 'integer', 'min:100', 'max:100000000'],
            'position' => ['required', 'integer', 'min:0', 'max:1000'],
        ];
    }
}
