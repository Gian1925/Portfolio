<?php

use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('portfolio');
});

Route::post('/send-message', [ContactController::class, 'send'])->name('contact.send');


