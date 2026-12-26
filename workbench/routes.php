<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dga/gallery');
Route::view('/specimens', 'specimens');

Route::view('/comparison', 'comparison');
Route::view('/screen-reader', 'screen-reader');

Route::view('/overlays', 'overlays');
Route::view('/notifications', 'notifications');
Route::view('/controls', 'controls');
Route::view('/themes', 'themes');
