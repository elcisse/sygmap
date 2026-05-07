<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('evaluations')->name('evaluations.')->group(function (): void {
    // Routes evaluations
});
