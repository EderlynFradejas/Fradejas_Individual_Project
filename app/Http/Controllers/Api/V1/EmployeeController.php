<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee;
use App\Http\Resources\V1\EmployeeResource;
use Illuminate\Http\Request;

class EmployeeController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($this->include('author')) {
            return EmployeeResource::collection(Employee::with('author')->paginate());
        }

        return EmployeeResource::collection(Employee::paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        if ($this->include('author')) {
            return new EmployeeResource(Employee::with('author')->findOrFail($employee->id));
        }

        return new EmployeeResource(Employee::findOrFail($employee->id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
