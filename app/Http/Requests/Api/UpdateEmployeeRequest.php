<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Permissions\V1\Abilities; 

class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
 
    public function authorize(): bool
    {
        return $this->user() && $this->user()->tokenCan(Abilities::UPDATE_EMPLOYEE);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:employees,email,' . $this->employee->id],
            'password' => ['sometimes', 'string', 'min:8', 'confirmed'],
        ];

        if ($this->user() && $this->user()->tokenCan(Abilities::UPDATE_ANY_EMPLOYEE)) {
            $rules['role'] = ['sometimes', 'string', 'in:admin,manager,employee'];
        }

        return $rules;
    }
}
