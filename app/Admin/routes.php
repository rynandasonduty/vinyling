<?php

use App\Admin\Controllers\SalesControllers;
use App\Admin\Controllers\UserManagementControllers;
use App\Admin\Controllers\VinylControllers;
use Illuminate\Routing\Router;
use OpenAdmin\Admin\Facades\Admin;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    $router->get('/', 'HomeController@index')->name('home');
    $router->resource('vinyls', VinylControllers::class);
    $router->resource('user-managements', UserManagementControllers::class);
    $router->resource('sales', SalesControllers::class);
});
