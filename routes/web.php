<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Doctor;
use App\Http\Controllers\Patient;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', [PublicController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:30,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Authenticated (all roles; also enforces is_active) ----------
Route::middleware(['auth', 'role:admin,doctor,patient'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/account/password', [AccountController::class, 'edit'])->name('account.password');
    Route::put('/account/password', [AccountController::class, 'update'])->middleware('throttle:6,1')->name('account.password.update');

    // Shared record pages. Every one is guarded by a Policy (404 on foreign records).
    Route::get('/records/appointments/{appointment}', [RecordController::class, 'appointment'])->name('records.appointment');
    Route::get('/records/prescriptions/{prescription}', [RecordController::class, 'prescription'])->name('records.prescription');
    Route::get('/records/invoices/{invoice}', [RecordController::class, 'invoice'])->name('records.invoice');
});

// ---------- Super Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
    Route::get('/doctors', [Admin\DoctorController::class, 'index'])->name('doctors.index');
    Route::get('/doctors/create', [Admin\DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors', [Admin\DoctorController::class, 'store'])->name('doctors.store');
    Route::patch('/doctors/{doctor}/toggle', [Admin\DoctorController::class, 'toggle'])->name('doctors.toggle');
    Route::get('/patients', [Admin\OverviewController::class, 'patients'])->name('patients');
    Route::get('/appointments', [Admin\OverviewController::class, 'appointments'])->name('appointments');
    Route::get('/invoices', [Admin\OverviewController::class, 'invoices'])->name('invoices');
});

// ---------- Doctor ----------
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/profile', [Doctor\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Doctor\ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('profile.complete')->group(function () {
        Route::get('/dashboard', Doctor\DashboardController::class)->name('dashboard');
        Route::get('/appointments', [Doctor\AppointmentController::class, 'index'])->name('appointments.index');
        Route::patch('/appointments/{appointment}/status', [Doctor\AppointmentController::class, 'updateStatus'])->name('appointments.status');
        Route::get('/patients', [Doctor\PatientController::class, 'index'])->name('patients.index');

        Route::get('/appointments/{appointment}/prescription/create', [Doctor\PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('/appointments/{appointment}/prescription', [Doctor\PrescriptionController::class, 'store'])->name('prescriptions.store');

        Route::get('/invoices', [Doctor\InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/appointments/{appointment}/invoice/create', [Doctor\InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/appointments/{appointment}/invoice', [Doctor\InvoiceController::class, 'store'])->name('invoices.store');
        Route::patch('/invoices/{invoice}/pay', [Doctor\InvoiceController::class, 'markPaid'])->name('invoices.pay');
    });
});

// ---------- Patient ----------
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', Patient\DashboardController::class)->name('dashboard');
    Route::get('/profile', [Patient\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Patient\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/find-doctor', [Patient\MatchController::class, 'index'])->name('find');
    Route::get('/book/{doctor}', [Patient\BookingController::class, 'create'])->name('book');
    Route::post('/book/{doctor}', [Patient\BookingController::class, 'store'])->middleware('throttle:20,1')->name('book.store');

    Route::get('/appointments', [Patient\AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/cancel', [Patient\AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('/prescriptions', [Patient\PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/invoices', [Patient\InvoiceController::class, 'index'])->name('invoices.index');
});
