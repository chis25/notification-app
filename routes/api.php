<?php

use App\Enums\Type;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::post('send', [NotificationController::class, 'send'])->name('send');
    Route::get('history/{user_id}', [NotificationController::class, 'history'])->name('history');
});
