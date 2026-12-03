<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => "admin-management.",
    'prefix' => "admin-management"
], function () {
    Route::get('/', ['uses' => 'Admin\AdminManagementController@index']);
    Route::get('deleted', ['uses' => 'Admin\AdminManagementController@deleted']);
    Route::get('info/{id?}', ['uses' => 'Admin\AdminManagementController@show']);

    Route::post('create', ['uses' => 'Admin\AdminManagementController@store']);

    Route::patch('edit/{id?}', ['uses' => 'Admin\AdminManagementController@update']);
    Route::delete('delete/{id?}', ['uses' => 'Admin\AdminManagementController@destroy']);
    Route::patch('restore/{id?}', ['uses' => 'Admin\AdminManagementController@restore']);
});
