<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('administration')->name('administration.')->group(function (): void {
    // Routes administration
});
