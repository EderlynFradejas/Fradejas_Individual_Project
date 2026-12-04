<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Employee;
use App\Http\Resources\V1\EmployeeResource;
use App\Http\Filters\V1\EmployeeFilter;
use App\Http\Requests\Api\V1\StoreEmployeeRequest;
use App\Http\Requests\Api\V1\ReplaceEmployeeRequest;
use App\Http\Requests\Api\V1\UpdateEmployeeRequest;
use Illuminate\Http\Request;

class EmployeeController extends APIController
{
    /**
     * Display a listing of the resource.
     */
    public function index(EmployeeFilter $filter)
    {
        return EmployeeResource::collection(Employee::with('author')->filter($filter)->paginate());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request)
    {
       if ($this->isAbleTo('create', Employee::class)) {
           $employee = Employee::create($request->validated());
           return new EmployeeResource($employee);
       }

       return $this->notAuthorized('You are not authorized to create an employee');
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
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
      if ($this->isAbleTo('update', $employee)) {
          $employee->update($request->validated());
          return new EmployeeResource($employee);
      }

      return $this->notAuthorized('You are not authorized to update this employee');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
       if ($this->isAbleTo('delete', $employee)) {
           $employee->delete();
           return $this->ok('Employee successfully deleted');
       }

       return $this->notAuthorized('You are not authorized to delete this employee');
    }

    public function replace(ReplaceEmployeeRequest $request, Employee $employee)
    {
        if ($this->isAbleTo('update', $employee)) {
            $employee->replace($request->validated());
            return new EmployeeResource($employee);
        }

        return $this->notAuthorized('You are not authorized to update this employee');
    }


}
