<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;


Route::view('admin','frontend.index')->name('admin');
Route::view('register','frontend.register');
Route::view('login','frontend.login')->name('login');
Route::view('list','frontend.list')->name('list');
Route::view('ui','ui.userview')->name('ui');
Route::view('table','frontend.table')->name('table');
Route::view('profile','frontend.profile')->name('profile');
Route::view('detail','ui.detail')->name('detail');
Route::view('blogs','ui.blog')->name('blogs')->name('blogs');
Route::view('about','ui.about')->name('about')->name('about');
Route::view('contact','ui.contact')->name('contact')->name('contact');
Route::view('contactpage','frontend.contactpage')->name('contactpage');

Route::post('registeruser',[UserController::class,'registeruser']);

Route::post('loginuser',[UserController::class,'loginuser']);

Route::get('dashboard',[UserController::class,'dashboardv'])->name('dashboard');

Route::get('userlogout',[UserController::class,'userlogout']);

Route::post('add_post',[UserController::class,'addpost']);

Route::get('listInfo',[UserController::class,'listInfo'])->name('listInfo');

Route::get('deletepost/{id}',[UserController::class,'deletepost']);

Route::get('editpost/{id}',[UserController::class,'editpost']);

Route::post('updatedData/{id}',[UserController::class,'updatedData']);

Route::get('/',[HomeController::class,'Home'])->name('home');

Route::get('blogs',[HomeController::class,'blogpage'])->name('blogs');

Route::get('detailpage/{id}',[HomeController::class,'detailpage']);

Route::post('updateprofilepage',[UserController::class,'updateprofilepage']);

Route::post('updateprofilep',[UserController::class,'updateprofilep']);

Route::post('sendmail',[HomeController::class,'sendmail']);

Route::get('contactpage',[UserController::class,'contactpage']);

Route::get('deletemsg/{id}',[UserController::class,'deletemsg']);

Route::get('detailmsg/{id}',[UserController::class,'detailmsg']);

Route::post('subscribe',[HomeController::class,'subscribe']);





