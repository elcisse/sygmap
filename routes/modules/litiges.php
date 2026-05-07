<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('litiges')->name('litiges.')->group(function (): void {
    // Routes litiges
});
