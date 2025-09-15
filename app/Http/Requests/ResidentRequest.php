<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResidentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $tenantId = tenant()?->id; // helper que ya creamos
        $id = $this->route('resident')?->id;

         return [
            'full_name'  => ['required','string','max:180'],
            'email'      => ['nullable','email','max:180',"unique:residents,email,{$id},id,tenant_id,".tenant()->id],
            'phone'      => ['nullable','string','max:50',"unique:residents,phone,{$id},id,tenant_id,".tenant()->id],
            'unit_label' => ['nullable','string','max:60'],
            'status'     => ['required','in:active,inactive'],
            'photo'      => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'], // 2MB
        ];
    }
}
