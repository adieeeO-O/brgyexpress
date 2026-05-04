<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentRequestController as AdminDocumentRequestController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ResidentController as AdminResidentController;
use App\Http\Controllers\Admin\SmsLogController as AdminSmsLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Resident\AppointmentController;
use App\Http\Controllers\Resident\DashboardController as ResidentDashboardController;
use App\Http\Controllers\Resident\DocumentRequestController;
use App\Http\Controllers\Resident\PaymentController;
use App\Http\Controllers\VerifyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/verify/{publicId}', [VerifyController::class, 'show'])->name('verify.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'resident'])->prefix('resident')->name('resident.')->group(function () {
    Route::get('/dashboard', ResidentDashboardController::class)->name('dashboard');

    Route::get('/document-requests/{document_request}/receipt', [DocumentRequestController::class, 'receipt'])->name('document-requests.receipt');

    Route::resource('document-requests', DocumentRequestController::class)->only(['index', 'create', 'store', 'show']);

    Route::resource('appointments', AppointmentController::class)->only(['index', 'create', 'store']);

    Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);
});

Route::middleware(['auth', 'official'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    Route::get('/residents', [AdminResidentController::class, 'index'])->name('residents.index');
    Route::get('/residents/{resident}/edit', [AdminResidentController::class, 'edit'])->name('residents.edit');
    Route::put('/residents/{resident}', [AdminResidentController::class, 'update'])->name('residents.update');

    Route::get('/document-requests', [AdminDocumentRequestController::class, 'index'])->name('document-requests.index');
    Route::get('/document-requests/{documentRequest}', [AdminDocumentRequestController::class, 'show'])->name('document-requests.show');
    Route::patch('/document-requests/{documentRequest}/notes', [AdminDocumentRequestController::class, 'updateNotes'])->name('document-requests.notes');
    Route::post('/document-requests/{documentRequest}/approve', [AdminDocumentRequestController::class, 'approve'])->name('document-requests.approve');
    Route::post('/document-requests/{documentRequest}/reject', [AdminDocumentRequestController::class, 'reject'])->name('document-requests.reject');
    Route::post('/document-requests/{documentRequest}/release', [AdminDocumentRequestController::class, 'release'])->name('document-requests.release');
    Route::post('/document-requests/{documentRequest}/archive', [AdminDocumentRequestController::class, 'archive'])->name('document-requests.archive');
    Route::get('/document-requests/{documentRequest}/pdf', [AdminDocumentRequestController::class, 'pdf'])->name('document-requests.pdf');

    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');

    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/verify', [AdminPaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    Route::get('/sms-log', [AdminSmsLogController::class, 'index'])->name('sms-log.index');
});
