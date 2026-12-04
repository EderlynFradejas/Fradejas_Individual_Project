<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms an Employee model into the JSON structure our API returns.
 */
class EmployeeResource extends JsonResource
{
    /**
     * Build the array that becomes the JSON response.
     */
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'employee',
            'id' => $this->id,

            // The employee's own fields
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'position' => $this->position,
                'department' => $this->department,
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Link to the employee's own endpoint
            'links' => [
                'self' => route('employees.show', [
                    'employee' => $this->id
                ]),
            ],
        ];
    }
}
