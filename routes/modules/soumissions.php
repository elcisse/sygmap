<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('soumissions')->name('soumissions.')->group(function (): void {
    // Routes soumissions
});
