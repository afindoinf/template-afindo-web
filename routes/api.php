<?php

use Illuminate\Support\Facades\Route;

Route::post('login', 'App\Http\Controllers\Api\AuthController@login');
Route::post('payment/notification', 'App\Http\Controllers\PaymentController@notification')->name('payment.notification');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', 'App\Http\Controllers\Api\AuthController@logout');
    Route::post('logout-all', 'App\Http\Controllers\Api\AuthController@logoutAll');
    Route::get('barang', 'App\Http\Controllers\Api\BarangController@index');
    Route::get('barang/{id}', 'App\Http\Controllers\Api\BarangController@show');
    Route::post('barang', 'App\Http\Controllers\Api\BarangController@store');
    Route::post('barang/{id}', 'App\Http\Controllers\Api\BarangController@update');
    Route::delete('barang/{id}', 'App\Http\Controllers\Api\BarangController@destroy');
    Route::get('barang/{id}/harga', 'App\Http\Controllers\Api\BarangController@harga');
    Route::post('barang/{id}/harga', 'App\Http\Controllers\Api\BarangController@hargaStore');
    Route::get('barang/{id}/diskon/{idsatuan}', 'App\Http\Controllers\Api\BarangController@diskon');
    Route::post('barang/{id}/diskon/{idsatuan}', 'App\Http\Controllers\Api\BarangController@diskonStore');
});
