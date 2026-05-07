<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('parametrage')->name('parametrage.')->group(function (): void {
    // Routes parametrage
});
