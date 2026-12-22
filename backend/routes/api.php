<?php

use App\Http\Controllers\Api\ContentController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [ContentController::class, 'home']);
Route::get('/articles/{slug}', [ContentController::class, 'article']);
Route::get('/pages/{slug}', [ContentController::class, 'page']);
Route::get('/events', [ContentController::class, 'events']);
Route::get('/events/{slug}', [ContentController::class, 'event']);
Route::get('/categories/{slug}', [ContentController::class, 'category']);
Route::get('/search', [ContentController::class, 'search']);
Route::post('/newsletter', [ContentController::class, 'newsletter'])->middleware('throttle:6,1');
