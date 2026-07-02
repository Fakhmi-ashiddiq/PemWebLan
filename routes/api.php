<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('profile', [AuthController::class, 'userProfile']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
});

Route::middleware('auth:api')->group(function () {
    // Projects
    Route::get('projects/statistics', [ProjectController::class, 'statistics']);
    Route::apiResource('projects', ProjectController::class);
    
    // Tasks
    Route::post('projects/{project}/tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::apiResource('projects.tasks', TaskController::class);
    
    // Comments
    Route::apiResource('tasks.comments', CommentController::class);
});
