<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubtaskController;

Route::apiResource('subtasks', SubtaskController::class);