<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/portal.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('dashboard', '/admin')->name('dashboard');
});

require __DIR__.'/settings.php';
