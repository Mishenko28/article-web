<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'contacts.',
    'prefix' => 'contacts',
], function () {
    Route::get('/', ['as' => 'index', 'uses' => 'ContactController@index']);
    Route::get('/{id}', ['as' => 'show', 'uses' => 'ContactController@show']);
});
