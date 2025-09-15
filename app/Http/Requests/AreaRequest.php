<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AreaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'   => ['required','string','max:120'],
            'type'   => ['nullable','string','max:60'],
            'active' => ['nullable','boolean'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge(['active' => (bool) $this->boolean('active')]);
    }
}
