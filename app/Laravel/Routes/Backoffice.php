<?php

use Illuminate\Support\Facades\Route;

$namespace = "App\Laravel\Controllers\Backoffice";

Route::group([
    'as' => 'backoffice.',
    'namespace' => $namespace,
    'prefix' => 'admin',
    'middleware' => ['web'],
], function () {
    include_once app_path('Laravel/Routes/Backoffice/Auth.php');

    Route::group(['middleware' => 'backoffice.auth'], function () {
        Route::get('logout', ['as' => 'logout', 'uses' => 'AuthenticationController@logout']);
        include_once app_path('Laravel/Routes/Backoffice/Dashboard.php');

        Route::group(['as' => 'cms.', 'prefix' => 'cms'], function () {
            include_once app_path('Laravel/Routes/Backoffice/CMS/Home.php');
            include_once app_path('Laravel/Routes/Backoffice/CMS/About.php');
            include_once app_path('Laravel/Routes/Backoffice/CMS/Contact.php');
            include_once app_path('Laravel/Routes/Backoffice/CMS/Articles.php');
        });

        include_once app_path('Laravel/Routes/Backoffice/Contact.php');
        include_once app_path('Laravel/Routes/Backoffice/Articles.php');
        include_once app_path('Laravel/Routes/Backoffice/Profile.php');
        include_once app_path('Laravel/Routes/Backoffice/UserManagement.php');
        include_once app_path('Laravel/Routes/Backoffice/AdminManagement.php');
    });
});
