<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('contrats')->name('contrats.')->group(function (): void {
    // Routes contrats
});
