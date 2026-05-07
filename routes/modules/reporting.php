<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('reporting')->name('reporting.')->group(function (): void {
    // Routes reporting
});
