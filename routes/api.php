<?php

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
Route::group(['middleware' => 'localization'], function () {
    Route::group(['middleware' => 'authenticate.to.uaa','namespace'=>'API'], function () {

    });
});

Route::get('categories','API\Samples\CategoryController@index');
Route::post('categories','API\Samples\CategoryController@store');
Route::put('categories/{id}','API\Samples\CategoryController@update');
Route::delete('categories/{id}','API\Samples\CategoryController@destroy');

Route::get('posts','API\Samples\PostController@index');
Route::post('posts','API\Samples\PostController@store');
Route::put('posts/{id}','API\Samples\PostController@update');
Route::delete('posts/{id}','API\Samples\PostController@destroy');


