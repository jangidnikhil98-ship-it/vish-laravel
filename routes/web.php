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

Auth::routes(); 

/*
 * Frontend Routes
 * Namespaces indicate folder structure
 */ 
Route::group(['namespace' => 'Frontend','as' => 'frontend.'], function(){    
    includeRouteFiles(__DIR__.'/frontend/'); 
}); 


Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');

/*
 * Backend Routes
 * Namespaces indicate folder structure
 */ 

Route::group(['namespace' => 'Backend','prefix' => 'admin', 'as' => 'admin.'], function(){   

       includeRouteFiles(__DIR__.'/backend/');
       
 });
