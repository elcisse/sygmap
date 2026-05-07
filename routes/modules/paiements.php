<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('paiements')->name('paiements.')->group(function (): void {
    // Routes paiements
});
