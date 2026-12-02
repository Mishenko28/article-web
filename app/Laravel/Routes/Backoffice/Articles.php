<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'articles.',
    'prefix' => 'articles',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ArticleManagementController@index']);
    Route::post('/', ['as' => 'toggle-active', 'uses' => 'ArticleManagementController@toggle_active']);
    Route::patch('/', ['as' => 'feature', 'uses' => 'ArticleManagementController@feature']);
    Route::delete('/', ['uses' => 'ArticleManagementController@clear_featured']);
});
