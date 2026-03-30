<?php
header('Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token, Authorization, Accept,charset,boundary,Content-Length');
header('Access-Control-Allow-Origin: *');

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KYCformController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\CoinController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts', [PostController::class, 'index']);

Route::get('/coinsdetails', [CoinController::class, 'coinsdetails']);

Route::get('/profileposts', [ProfileController::class, 'index']);

Route::post('/studentformpost', [ScholarshipController::class, 'store']);
Route::get('/studentformpost', [ScholarshipController::class, 'index']);

Route::get('/register', [AuthController::class, 'index']);

Route::post('/submitkyc', [KYCformController::class, 'store']);
Route::post('/submitkycimages', [KYCformController::class, 'upload']);
Route::get('/submitkyc', [KYCformController::class, 'index']);


Route::controller(AuthController::class)->group(function () {
    // Route::get('login', 'login');
    Route::post('login', 'login');
    Route::post('register', 'register');
    Route::post('logout', 'logout');
    Route::post('refresh', 'refresh');
});
