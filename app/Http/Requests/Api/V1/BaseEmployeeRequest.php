<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BaseEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Map nested JSON attributes to model columns.
     */
    protected function mappedAttributes(): array
    {
        $attributes = $this->input('attributes', []);

        return [
            'name' => $attributes['name'] ?? null,
            'email' => $attributes['email'] ?? null,
            'phone' => $attributes['phone'] ?? null,
            'position' => $attributes['position'] ?? null,
            'department' => $attributes['department'] ?? null,
            'status' => $attributes['status'] ?? null,
        ];
    }

    /**
     * Use mapped attributes as validation data.
     */
    public function validationData(): array
    {
        return $this->mappedAttributes();
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'This email address is already registered.',
        ];
    }
}