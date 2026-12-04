<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\EmployeeFilter;
use App\Http\Resources\V1\EmployeeResource;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class UserEmployeeController extends Controller
{
    public function index(User $user, EmployeeFilter $filter)
    {
        return EmployeeResource::collection(
            Employee::whereIn('id', $user->employees()->filter($filter)->pluck('id'))->paginate()
        );
    }
}
