<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Api";

Route::group([
    'as' => "api.",
    'namespace' => $namespace,
    'middleware' => ["api"]
], function () {
    Route::get('health', ['uses' => 'SettingController@health']);
    Route::get('cms', ['uses' => 'CMSController@index']);
    Route::get('articles', ['uses' => 'ArticleController@index']);

    Route::group(['as' => 'admin.', 'prefix' => "admin"], function () {
        include_once app_path('Laravel/Routes/Api/Admin/Auth.php');

        Route::group(['middleware' => ["api.auth-admin"]], function () {
            include_once app_path('Laravel/Routes/Api/Admin/AdminManagement.php');
            include_once app_path('Laravel/Routes/Api/Admin/UserManagement.php');
            include_once app_path('Laravel/Routes/Api/Admin/CMS.php');
        });
    });

    Route::group(['as' => 'user.', 'prefix' => "user"], function () {
        include_once app_path('Laravel/Routes/Api/user/Auth.php');

        Route::group(['middleware' => ["api.auth"]], function () {
            include_once app_path('Laravel/Routes/Api/User/Article.php');
        });
    });
});
