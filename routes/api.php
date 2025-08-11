<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\API\DiaryController;

Route::group(['namespace' => 'App\Http\Controllers\API'], function () {
    // --------------- Register and Login ----------------//
    Route::post('register', 'AuthenticationController@register')->name('register');
    Route::post('login', 'AuthenticationController@login')->name('login');

    // ------------------ Get Data ----------------------//
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('get-user', 'AuthenticationController@userInfo')->name('get-user');
        Route::post('logout', 'AuthenticationController@logOut')->name('logout');

        //--------------------- DAILY DIARY -----------------------------------//
        Route::get('diaries', [DiaryController::class, 'showAllDiaries']);
        Route::get('diaries/user/{user_id}', [DiaryController::class, 'showUserDiaries']);
        Route::get('diary/{id}', [DiaryController::class, 'showOneDiary']);
        Route::post('diaries', [DiaryController::class, 'create']);
        Route::put('diary/{id}', [DiaryController::class, 'update']);
    });
});
Route::apiResource('projects', ProjectController::class);

// //--------------------- DAILY DIARY -----------------------------------//
// Route::get('diaries', [DiaryController::class, 'showAllDiaries']);
// Route::get('diaries/user/{user_id}', [DiaryController::class, 'showUserDiaries']);
// Route::get('diary/{id}', [DiaryController::class, 'showOneDiary']);
// Route::post('diaries', [DiaryController::class, 'create']);
// Route::put('diary/{id}', [DiaryController::class, 'update']);
