<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\PushNotificationController;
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

Route::get('/', function () {
    return view('home');
});
Route::get('/first', function(){
    return view('first');
});
Route::get('/hotels', [MainController::class, 'hotelsView'])->name('hotels');
Route::post('/hotels', [MainController::class, 'createBooking'])->name('create-booking');
Route::get('/hotels/booking-details/{booking_ref}', [MainController::class, 'bookingDetailView'])->name('booking-detail-view');
Route::get('/booking-detail', function(){
    return view('booking-detail');
});
// Admin Routes
Route::get('/admin', function(){
    return view('admin.login');
})->name('login-view');
Route::get('/admin/signup', function(){
    return view('admin.signup');
})->name('signup-view');
Route::post('/admin/signup', [MainController::class, 'registerUser'])->name('register-user');
Route::post('/admin/login', [MainController::class, 'loginUser'])->name('login-user');
Route::get('/admin/logout', [MainController::class, 'doLogout'])->name('do-logout');

Route::get('/admin/add-hotel-details', [MainController::class, 'addHotelDetailsView'])->name('hotel-setup');
Route::post('/admin/add-hotel', [MainController::class, 'addHotel'])->name('add-hotel');
Route::post('/admin/add-room-categories', [MainController::class, 'addRoomCategory'])->name('add-room-category');
Route::post('/admin/add-room', [MainController::class, 'addRoom'])->name('add-room');
Route::get('/admin/home', [MainController::class, 'adminHomeView'])->name('admin-home');
Route::get('/admin/booking-details/{booking_ref}', [MainController::class, 'adminBookingDetailView'])->name('admin-booking-detail-view');
Route::post('/admin/update-booking/', [MainController::class,'bookingAction'])->name('booking-action');


Route::get('/test', [MainController::class, 'getAllCustomers']);

//Push Notification Routes
Route::post('/save-push-notification-sub', [PushNotificationController::class, 'saveSubscription']);
Route::post('/send-push-notification', [PushNotificationController::class, 'sendNotification']);