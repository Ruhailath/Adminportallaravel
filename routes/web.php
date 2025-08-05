<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::group(['prefix' => 'user','as'=>'user.'],function(){
//     Route::get('/about-us','Frontendcontroller@about_us')->name('about-us');
//     Route::get('/services','Frontendcontroller@services')->name('services');
// });
Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');



Route::get('/about-us','Frontendcontroller@about_us')->name('about-us');
Route::get('/services','Frontendcontroller@services')->name('services');
Route::get('/show-employee','Frontendcontroller@userdata')->name('show.employee');

Route::group(['middleware' => 'user_auth'], function () {
    Route::get('/','Frontendcontroller@homePage')->name('welcome');
    Route::get('/new-employee','Frontendcontroller@create')->name('create.employee');
    Route::post('/save-employee','Frontendcontroller@save')->name('save.employee');
    Route::get('/view-employee/{empid}','Frontendcontroller@view')->name('view.employee');
    Route::get('/edit-employee/{empid}','Frontendcontroller@edit')->name('edit.employee');
    Route::post('/update-employee','Frontendcontroller@update')->name('update.employee');
    Route::get('/delete-employee/{empid}','Frontendcontroller@delete')->name('delete.employee');
    Route::get('/activate-employee/{empid}','Frontendcontroller@activate')->name('activate.employee');
    Route::get('/force-delete-employee/{empid}','Frontendcontroller@forceDelete')->name('force.delete.employee');
});


// Route::delete('/delete-employee/{empid}','Frontendcontroller@delete')->name('delete.employee');





