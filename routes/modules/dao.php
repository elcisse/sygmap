<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('dao')->name('dao.')->group(function (): void {
    // Routes dao
});
