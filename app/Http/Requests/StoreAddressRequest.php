<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Coerción de tipos estricta y desinfección implícita
            'entity_type'    => 'required|in:user,company,foreign',
            'address_type'   => 'nullable|string|max:50',
            'postal_code_id' => 'required|integer|exists:postal_codes,postal_code_id',
            'street_name'    => 'required|string|max:255',
            'ext_number'     => 'required|string|max:20',
            'int_number'     => 'nullable|string|max:20',
            'phone_number'   => 'required|string|regex:/^\+?[0-9]{10,15}$/',
        ];
    }

    protected function prepareForValidation()
    {
        // Prevención de inyección JS / HTML (XSS) mediante desinfección de strings
        $this->merge([
            'street_name'  => strip_tags($this->street_name),
            'address_type' => strip_tags($this->address_type),
        ]);
    }
}