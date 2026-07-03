<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

Route::post('/submit-user', [DemoController::class, 'submit_user']);
