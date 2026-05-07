<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('planification')->name('planification.')->group(function (): void {
    // Routes planification
});
