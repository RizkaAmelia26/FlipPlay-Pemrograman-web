<?php

use App\Models\Media;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/media', function () {
    $media = Media::with('users')->get();
    return view('media.index', compact('media'));
});
