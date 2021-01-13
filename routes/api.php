<?php

use App\Http\Controllers\SettingController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DepartmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


// category
Route::post('/get_categories', [CategoryController::class, 'getCategories']);
Route::post('/add_category', [CategoryController::class, 'addCategory']);
Route::post('/update_category', [CategoryController::class, 'updateCategory']);
Route::post('/delete_category', [CategoryController::class, 'deleteCategory']);


// product
Route::post('/get_products', [ProductController::class, 'getProducts']);
Route::post('/add_product', [ProductController::class, 'addProduct']);
Route::post('/update_product', [ProductController::class, 'updateProduct']);
Route::post('/delete_product', [ProductController::class, 'deleteProduct']);


// setting
Route::get('/get_settings', [SettingController::class, 'getSettings']);
Route::post('/update_settings', [SettingController::class, 'updateSettings']);
