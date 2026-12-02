<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'articles.',
    'prefix' => 'articles',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticlesController@index']);
    Route::get('create', ['as' => 'create', 'uses' => 'ArticlesController@create']);
    Route::post('create', ['as' => 'store', 'uses' => 'ArticlesController@store']);
    Route::get('{id}/edit', ['as' => 'edit', 'uses' => 'ArticlesController@edit']);
    Route::post('{id}/edit', ['as' => 'update', 'uses' => 'ArticlesController@update']);
    Route::delete('/', ['uses' => 'ArticlesController@destroy']);
});
