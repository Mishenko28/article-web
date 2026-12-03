<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => "articles",
    'as' => 'articles.'
], function () {
    Route::get('/', ['uses' => 'User\ArticleController@index']);
    Route::get('deleted', ['uses' => 'User\ArticleController@deleted']);
    Route::get('info/{id?}', ['uses' => 'User\ArticleController@show']);

    Route::post('create', ['uses' => 'User\ArticleController@store']);

    Route::patch('edit/{id?}', ['uses' => 'User\ArticleController@update']);
    Route::delete('delete/{id?}', ['uses' => 'User\ArticleController@destroy']);
    Route::patch('restore/{id?}', ['uses' => 'User\ArticleController@restore']);
});
