<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\HomepageSettingController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\TestimonialController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/homepage-settings', [HomepageSettingController::class, 'index']);
Route::get('/problem-frame', [HomepageSettingController::class, 'problemFrame']);
Route::get('/homepage-settings/problem-frame', [HomepageSettingController::class, 'problemFrame']);
Route::get('/why-play-on', [HomepageSettingController::class, 'whyPlayOn']);
Route::get('/homepage-settings/why-play-on', [HomepageSettingController::class, 'whyPlayOn']);
Route::get('/kenapa-play-on', [HomepageSettingController::class, 'whyPlayOn']);
Route::get('/testimonials', [TestimonialController::class, 'index']);
Route::get('/tags', [TagController::class, 'index']);
Route::get('/projects/highlights', [ProjectController::class, 'highlights']);
Route::get('/projects/featured', [ProjectController::class, 'featured']);
Route::get('/featured', [ProjectController::class, 'featured']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{slug}', [ProjectController::class, 'show']);
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{slug}', [ServiceController::class, 'show']);
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{slug}', [ArticleController::class, 'show']);
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:10,1');
