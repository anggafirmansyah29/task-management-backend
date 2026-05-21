<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di file ini otomatis memiliki prefix /api
| Contoh: /tasks akan menjadi /api/tasks
|
*/

Route::apiResource('tasks', TaskController::class);