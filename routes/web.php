<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

foreach (glob(__DIR__.'/modules/*.php') as $routeFile) {
    require $routeFile;
}
