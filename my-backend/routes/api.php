<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailSubmissionController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Route::post('/email-submissions', [EmailSubmissionController::class, 'store']);
// use App\Http\Controllers\EmailSubmissionController;

Route::post('/email-submissions', [EmailSubmissionController::class, 'store']);
Route::get('/qr/{id}', [EmailSubmissionController::class, 'showQrDetails'])->name('qr.details');


// Route::get('/qr/{id}', [EmailSubmissionController::class, 'showQrDetails'])->name('qr.details');


