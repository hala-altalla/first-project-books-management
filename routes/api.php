<?php

use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
/*
Route::post('books',[BookController::class,'store1']);
Route::put('books/{book_id}',[BookController::class,'update1']);
Route::get('books',[BookController::class,'index']);
Route::get('books/{book_id}',[BookController::class,'show']);
Route::delete('books/{book_id}',[BookController::class,'destroy']);



*/

//bounse requerments
Route::apiResource('books',BookController::class);
