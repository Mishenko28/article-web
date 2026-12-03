<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => "auth.",
    'prefix' => "auth"
], function () {
    Route::post('login', ['uses' => 'Admin\AuthenticationController@login']);

    Route::group(['middleware' => ["api.auth-admin"]], function () {
        Route::post('logout', ['uses' => 'Admin\AuthenticationController@logout']);
        Route::post('refresh-token', ['uses' => 'Admin\AuthenticationController@refresh_token']);
        Route::post('check-login', ['uses' => 'Admin\AuthenticationController@check_login']);
    });
});
