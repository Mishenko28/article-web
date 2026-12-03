<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => "cms",
    'as' => 'cms.'
], function () {
    Route::get('/', ['uses' => 'Admin\CMSController@index']);
    Route::get('deleted', ['uses' => 'Admin\CMSController@deleted']);
    Route::get('info/{id?}', ['uses' => 'Admin\CMSController@show']);

    Route::post('create', ['uses' => 'Admin\CMSController@store']);

    Route::patch('edit/{id?}', ['uses' => 'Admin\CMSController@update']);
    Route::delete('delete/{id?}', ['uses' => 'Admin\CMSController@destroy']);
    Route::patch('restore/{id?}', ['uses' => 'Admin\CMSController@restore']);
});
