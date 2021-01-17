<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */



Route::post('/login', [AuthController::class, 'login']);

Route::group(['middleware' => ['api.auth']], function () {

    Route::get('/check_auth', function () { return response(true); });
    Route::get('/current_user', [AuthController::class, 'getCurrentUser']);

    Route::get('/get_dashboard_data', [DashboardController::class, 'dashboardData']);

    Route::group(['middleware' => ['permit']], function () {

        Route::post('/get_sales', [SaleController::class, 'getSales']);

        Route::post('/add_category', [CategoryController::class, 'addCategory']);
        Route::post('/update_category', [CategoryController::class, 'updateCategory']);
        Route::post('/delete_category', [CategoryController::class, 'deleteCategory']);

        Route::post('/get_users', [UserController::class, 'getUsers']);
        Route::post('/add_user', [UserController::class, 'addUser']);
        Route::post('/delete_user', [UserController::class, 'deleteUser']);

        Route::post('/update_settings', [SettingController::class, 'updateSettings']);

    });

    Route::post('/update_user', [UserController::class, 'updateUser']);

    Route::post('/get_categories', [CategoryController::class, 'getCategories']);

    Route::post('/get_products', [ProductController::class, 'getProducts']);
    Route::post('/add_product', [ProductController::class, 'addProduct']);
    Route::post('/update_product', [ProductController::class, 'updateProduct']);
    Route::post('/delete_product', [ProductController::class, 'deleteProduct']);

    Route::get('/get_settings', [SettingController::class, 'getSettings']);

    Route::post('/add_sale', [SaleController::class, 'addSale']);

});
