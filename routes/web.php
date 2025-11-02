<?php

use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/envoyer', [ContactController::class, 'store'])->name('contact.store');
