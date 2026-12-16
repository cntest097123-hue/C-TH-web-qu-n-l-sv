<?php

use App\Http\Controllers\Api\V1\StudentApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'role:admin'])
    ->prefix('v1')
    ->group(function (): void {
        Route::get('/students', [StudentApiController::class, 'index'])
            ->name('api.v1.students.index');
    });
