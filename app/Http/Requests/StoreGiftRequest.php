<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGiftRequest extends FormRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'donor_name' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
            'show_on_wall' => ['boolean'],
            'amount_cents' => ['required', 'integer', 'min:100', 'max:5000000'],
        ];
    }
}
