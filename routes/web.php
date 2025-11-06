<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BillingController;

// Route::get('/', function () {
//     return view('welcome');


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

// Patient Routes
Route::resource('patients', PatientController::class);
Route::get('patients/{patient}/medical-records', [PatientController::class, 'medicalRecords'])->name('patients.medical-records');

// Doctor Routes
Route::resource('doctors', DoctorController::class);
Route::get('doctors/{doctor}/schedule', [DoctorController::class, 'schedule'])->name('doctors.schedule');

// Appointment Routes
Route::resource('appointments', AppointmentController::class);
Route::post('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');

// Billing Routes
Route::resource('bills', BillingController::class);
Route::post('bills/{bill}/payment', [BillingController::class, 'processPayment'])->name('bills.payment');

// Authentication Routes
Auth::routes();

