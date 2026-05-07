<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('execution')->name('execution.')->group(function (): void {
    // Routes execution
});
