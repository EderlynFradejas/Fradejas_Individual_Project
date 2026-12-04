<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ReplaceEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
   
  public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees', 'email')
                    ->ignore($this->route('employee')),
            ],

            'phone' => ['required', 'string', 'max:20'],

            'position' => ['required', 'string', 'max:255'],

            'department' => ['required', 'string', 'max:255'],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }
}