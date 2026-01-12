<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| REGISTRATION (ROLE LOCKED)
|--------------------------------------------------------------------------
*/

Route::post('/register/donor', [RegisterController::class, 'registerDonor']);
Route::post('/register/recipient', [RegisterController::class, 'registerRecipient']);


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

// Main login selection page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Donor login
Route::get('/donor-login', function () {
    return view('auth.donor-login');
})->name('login.donor');

Route::post('/donor-login', [LoginController::class, 'login']);

// Recipient login
Route::get('/recipient-login', function () {
    return view('auth.recipient-login');
})->name('login.recipient');

Route::post('/recipient-login', [LoginController::class, 'login']);

// Admin login
Route::get('/admin/login', function () {
    return view('auth.admin-login');
})->name('admin.login');

Route::post('/admin/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| DASHBOARDS (ROLE PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:donor'])->get('/donor/dashboard', function () {
    return view('dashboard.donor');
})->name('donor.dashboard');

Route::middleware(['auth', 'role:recipient'])->get('/recipient/dashboard', function () {
    return view('dashboard.recipient');
})->name('recipient.dashboard');

Route::middleware(['auth', 'role:admin'])->get('/admin/dashboard', function () {
    return view('dashboard.admin');
})->name('admin.dashboard');


/*
|--------------------------------------------------------------------------
| PUBLIC / INFORMATIONAL PAGES (UNCHANGED)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('homepage');
});

Route::get('/mission', function () {
    return view('mission');
});

Route::get('/faq', function () {
    return view('faq');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/success', function () {
    return view('success');
});

Route::get('/alert-match', function () {
    return view('alert-match');
});

Route::get('/medical-review', function () {
    return view('medical-review');
});

Route::get('/consent-docs', function () {
    return view('consent-docs');
});

Route::get('/coming-soon', function () {
    return view('coming-soon');
});
