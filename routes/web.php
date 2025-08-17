<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// index , store , update , delete , getdata
Route::get('/', function () {
    return view('index');
});

Route::prefix('admin')->name('admin.')->group(function(){
     Route::prefix('users')->name('user.')->controller(UserController::class)->group(function(){
         Route::get('/' , 'index')->name('index');
         Route::get('/getdata' , 'getdata')->name('getdata') ;
         Route::post('/store' , 'store')->name('store') ;
         Route::post('/update' , 'update')->name('update') ;
         Route::post('/delete' , 'delete')->name('delete') ;
     });
});




