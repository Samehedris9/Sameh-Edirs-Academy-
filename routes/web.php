<?php

use Illuminate\Support\Facades\Route;

// Single-page application entry point. API and health URLs are excluded so
// that unknown API paths return a JSON 404 and never the HTML shell.
Route::view('/{path?}', 'app')->where('path', '^(?!(api|sanctum|up)(/|$)).*$')->name('spa');
