<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AnnouncementController;
Route::get('/',[CustomerController::class,'home'])->name('customer.home');
Route::get('/book',[CustomerController::class,'booking'])->name('customer.booking');
Route::post('/book',[CustomerController::class,'storeBooking'])->name('customer.booking.store');
Route::get('/booking/confirmation/{reservation}',[CustomerController::class,'confirmation'])->name('customer.confirmation');
Route::get('/news',[CustomerController::class,'news'])->name('customer.news');
Route::get('/news/{announcement}',[CustomerController::class,'showNews'])->name('customer.news.show');
Route::view('/about','customer.about')->name('customer.about');
Route::view('/entrance-fees','customer.fees')->name('customer.fees');
Route::view('/contact','customer.contact')->name('customer.contact');
Route::prefix('admin')->group(function(){ Route::get('/',fn()=>redirect()->route('reservations.index'))->name('admin.home'); Route::resource('reservations',ReservationController::class)->only(['index','edit','update','destroy']); Route::resource('announcements',AnnouncementController::class)->except(['show']); });
