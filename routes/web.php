<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;

Route::get('/',[AdminController::class,'home']);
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
Route::get('/view_salle', [AdminController::class, 'view_salle'])->name('view_salle');
Route::post('/add_salle', [AdminController::class, 'add_salle']);
Route::get('/create_salle',[AdminController::class,'create_salle']);
Route::get('/salle_delete/{id}', [AdminController::class, 'salle_delete']);
Route::post('/salle_edit/{id}', [AdminController::class, 'salle_edit']);
Route::get('/salle_update/{id}', [AdminController::class, 'salle_update']);
Route::post('/search-salle', [AdminController::class, 'searchSalle']);
Route::get('/view_bookingsalle', [AdminController::class, 'view_bookingsalle']);

Route::post('/add_bookingsalle/{id}', [HomeController::class, 'add_bookingsalle']);

Route::get('/bookingsalle_detail/{id}', [AdminController::class, 'bookingsalle_detail'])->name('bookingsalle_detail');
Route::get('/bookingsalle_delete/{id}', [AdminController::class, 'bookingsalle_delete']);
Route::get('/bookingsalle_update/{id}', [AdminController::class, 'bookingsalle_update'])->name('bookingsalle_update');
Route::post('/bookingsalle_edit/{id}', [AdminController::class, 'bookingsalle_edit']);
Route::get('/reject_bookingsalle/{id}', [AdminController::class, 'reject_bookingsalle']);
Route::get('/facture/{id}', [HomeController::class, 'facture'])->name('facture');
Route::get('/filter_bookingsalle', [AdminController::class, 'filter_bookingsalle']);
Route::get('/generatepdf_salleAttente', [HomeController::class, 'generatepdf_salleAttente'])->name('generatepdf_salleAttente');

Route::get('/checkAvailability', [AdminController::class, 'checkAvailability']);
Route::get('/sallereservation', [AdminController::class, 'sallereservation']);
Route::post('/add_bookingsalleuser', [HomeController::class, 'add_bookingsalleuser']);

Route::get('/generatePdf_bookingsalle', [HomeController::class, 'generatePdf_bookingsalle'])->name('generatePdf_bookingsalle');
Route::get('/view_user', [AdminController::class, 'view_user'])->name('view_user');
Route::get('/create_user',[AdminController::class,'create_user']);
Route::post('/add_user', [AdminController::class, 'add_user'])->name('add_user');
Route::get('/user_update/{id}', [AdminController::class, 'user_update']);
Route::post('/user_edit/{id}', [AdminController::class, 'user_edit']);
Route::get('/user_delete/{id}', [AdminController::class, 'user_delete']);