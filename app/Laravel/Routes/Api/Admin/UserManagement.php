<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => "user-management.",
    'prefix' => "user-management"
], function () {
    Route::get('/', ['uses' => 'Admin\UserManagementController@index']);
    Route::get('deleted', ['uses' => 'Admin\UserManagementController@deleted']);
    Route::get('info/{id?}', ['uses' => 'Admin\UserManagementController@show']);

    Route::post('create', ['uses' => 'Admin\UserManagementController@store']);

    Route::patch('edit/{id?}', ['uses' => 'Admin\UserManagementController@update']);
    Route::delete('delete/{id?}', ['uses' => 'Admin\UserManagementController@destroy']);
    Route::patch('restore/{id?}', ['uses' => 'Admin\UserManagementController@restore']);
});
