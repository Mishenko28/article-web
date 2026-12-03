<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => "auth.",
    'prefix' => "auth"
], function () {
    Route::post('login', ['uses' => 'User\AuthenticationController@login']);

    Route::group(['middleware' => ["api.auth"]], function () {
        Route::post('logout', ['uses' => 'User\AuthenticationController@logout']);
        Route::post('refresh-token', ['uses' => 'User\AuthenticationController@refresh_token']);
        Route::post('check-login', ['uses' => 'User\AuthenticationController@check_login']);
    });
});
