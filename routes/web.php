<?php

use App\Helpers\CacheHelper;
use Buki\AutoRoute\Facades\Route as AutoRoute;
use Illuminate\Support\Facades\Route;

Route::get('login', 'App\Http\Controllers\Auth\LoginController@index')->name('login');
Route::get('lupa-password', 'App\Http\Controllers\Auth\LoginController@lupa_password')->name('lupa_password');
Route::post('proses_login', 'App\Http\Controllers\Auth\LoginController@proses_login')->name('proses_login');
Route::post('proses_lupa_password', 'App\Http\Controllers\Auth\LoginController@proses_lupa_password')->name('proses_lupa_password');
Route::get('logout', 'App\Http\Controllers\Auth\LoginController@logout')->name('logout');
Route::get('reset/{id}/{tanggal}', 'App\Http\Controllers\Auth\LoginController@reset')->name('reset');
Route::post('proses_reset', 'App\Http\Controllers\Auth\LoginController@proses_reset')->name('proses_reset');

Route::middleware('auth')->group(function () {
    Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');
    // AutoRoute::auto('home', 'App\Http\Controllers\HomeController');

    // Profile routes
    Route::get('profile', 'App\Http\Controllers\ProfileController@index')->name('profile.edit');
    Route::post('profile/update', 'App\Http\Controllers\ProfileController@update')->name('profile.update');

    // Payment
    Route::get('payment/{noTrans}', 'App\Http\Controllers\PaymentController@pay')->name('payment.pay');

    // Private file access routes
    Route::prefix('private-file')->name('private.file.')->group(function () {
        // User profile photos
        Route::get('user-photo/{filename}', 'App\Http\Controllers\PrivateFileController@userPhoto')
            ->name('user.photo');
        Route::get('user-photo-url/{filename}', 'App\Http\Controllers\PrivateFileController@userPhotoUrl')
            ->name('user.photo.url');

        // Generic private file access
        Route::get('download/{type}/{filename}', 'App\Http\Controllers\PrivateFileController@download')
            ->name('download');
        Route::get('view/{type}/{filename}', 'App\Http\Controllers\PrivateFileController@view')
            ->name('view');
    });

    Route::middleware('cek.akses.user')->group(function () {
        // $routes = CacheHelper::getAksesCache();
        // if ($routes) {
        //     foreach ($routes as $row) {
        //         $method = explode('|', $row->Method ?? 'auto');
        //         if ($row->Url != '') {
        //             foreach ($method as $met) {
        //                 if (class_exists("$row->Url")) {
        //                     if ($met == 'auto') {
        //                         AutoRoute::auto($row->Slug, "$row->Url");
        //                     } else {
        //                         Route::$met($row->Slug, "$row->Url");
        //                     }
        //                 } else {
        //                     if (env('APP_DEBUG')) {
        //                         return "class $row->Url<br>";
        //                     }
        //
        //                     return '';
        //                 }
        //             }
        //         }
        //     }
        // }
    });
});

// Routes untuk dependency dropdown supplier
Route::get('manajemen-supplier/kabupaten', 'App\Http\Controllers\Manajemen\SupplierController@getKabupaten');
Route::get('manajemen-supplier/kecamatan', 'App\Http\Controllers\Manajemen\SupplierController@getKecamatan');
Route::get('manajemen-supplier/desa', 'App\Http\Controllers\Manajemen\SupplierController@getDesa');

// Routes untuk dependency dropdown member
Route::get('manajemen-member/kabupaten', 'App\Http\Controllers\Manajemen\MemberController@getKabupaten');
Route::get('manajemen-member/kecamatan', 'App\Http\Controllers\Manajemen\MemberController@getKecamatan');
Route::get('manajemen-member/desa', 'App\Http\Controllers\Manajemen\MemberController@getDesa');
