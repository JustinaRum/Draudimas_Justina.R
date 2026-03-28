<?php

use App\Http\Controllers\OwnerController;

Route::resource('owners', OwnerController::class)->middleware('auth');
