<?php   

use App\Http\Controller\Api\V1\AuthController;
use App\Http\Controller\Api\V1\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controller\Api\V1\AuthorsController;
use App\Http\Controller\Api\V1\UserEmployeeController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
});

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
});

Route::prefix('v1')->group(function () {
    Route::get('/employees', [EmployeeController::class, 'index']);
    Route::post('/employees', [EmployeeController::class, 'store']);
    Route::get('/employees/{id}', [EmployeeController::class, 'show']);
    Route::put('/employees/{id}', [EmployeeController::class, 'update']);
    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);
});

Route::put('/employees/{employee}', [EmployeeController::class, 'replace']);
Route::patch('/employees/{employee}', [EmployeeController::class, 'update']);

Route::apiResource('employees', EmployeeController::class)->only([
    'index', 'show', 'store', 'update', 'destroy'
]);

Route::get('/users/{user}/employees', [UserEmployeeController::class, 'index']);