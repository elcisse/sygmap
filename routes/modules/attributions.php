<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('attributions')->name('attributions.')->group(function (): void {
    // Routes attributions
});
