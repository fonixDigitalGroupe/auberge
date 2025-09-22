<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::redirect('/', '/login');

// Temporary route to provision an admin user (remove after use)
Route::get('/setup-admin', function () {
    $email = 'admin@hotel.local';
    $user = User::where('email', $email)->first();
    if (!$user) {
        $user = User::create([
            'name' => 'Administrator',
            'email' => $email,
            'phone' => '0000000000',
            'usertype' => 'admin',
            'password' => Hash::make('Admin@12345'), // default password
        ]);
        return 'Admin created. Email: '.$email.' | Password: Admin@12345';
    }
    return 'Admin already exists. Email: '.$email;
});

Route::get('/home',[AdminController::class,'index'])->name('home');
Route::get('/create_room',[AdminController::class,'create_room']);
Route::get('/room_update/{id}', [AdminController::class, 'room_update']);
Route::get('/view_booking', [AdminController::class, 'view_booking']);
Route::post('/add_room', [AdminController::class, 'add_room']);
Route::get('/view_room', [AdminController::class, 'view_room'])->name('view_room');
Route::get('/room_delete/{id}', [AdminController::class, 'room_delete']);
Route::get('/booking_delete/{id}', [AdminController::class, 'booking_delete']);
Route::get('/approve_book/{id}', [AdminController::class, 'approve_book']);
Route::get('/reject_book/{id}', [AdminController::class, 'reject_book']);
Route::post('/room_edit/{id}', [AdminController::class, 'room_edit']);
Route::get('/bookings', [AdminController::class, 'bookings']);
Route::get('/about', function () { return view('home.aboutpage');});
Route::get('/filter_booking', [AdminController::class, 'filter_booking']);
Route::post('/contact', [HomeController::class, 'contact']);
Route::get('/message_delete/{id}', [HomeController::class, 'message_delete']);
Route::get('/room_detail/{id}', [HomeController::class, 'room_detail']);
Route::post('/add_booking/{id}', [HomeController::class, 'add_booking']);
Route::get('/view_message', [HomeController::class, 'view_message']);
Route::get('/generate_pdf', [HomeController::class, 'generatePdf'])->name('generate_pdf');
Route::get('/generate_pdf1', [HomeController::class, 'generatePdf1'])->name('generate_pdf1');
Route::get('/checkAvailability', [AdminController::class, 'checkAvailability']);
Route::get('/view_user', [AdminController::class, 'view_user'])->name('view_user');
Route::get('/create_user',[AdminController::class,'create_user']);
Route::post('/add_user', [AdminController::class, 'add_user'])->name('add_user');
Route::get('/user_update/{id}', [AdminController::class, 'user_update']);
Route::post('/user_edit/{id}', [AdminController::class, 'user_edit']);
Route::get('/user_delete/{id}', [AdminController::class, 'user_delete']);