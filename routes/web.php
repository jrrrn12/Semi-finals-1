<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

Route::get('/send-test-mail', function () {
    $details = [
        'title' => 'Mailtrap test',
        'body' => 'This email was sent to Mailtrap from Laravel.',
        'subject' => 'Test Mail from Laravel'
    ];

    Mail::to('any@example.test')->send(new TestMail($details));

    return 'Test email sent. Check your Mailtrap inbox.';
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
