<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyRequestsController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\RescueController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/centers', [CenterController::class, 'index'])->name('centers');
Route::get('/centers/{center}', [CenterController::class, 'show'])->name('centers.show');
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/centers/{center}/book', [CenterController::class, 'bookingForm'])->name('centers.book');
    Route::post('/centers/{center}/book', [CenterController::class, 'storeBooking'])->name('centers.book.store');
    Route::post('/parts/{part}/inquire', [PartController::class, 'inquire'])->name('parts.inquire');
    Route::post('/rescue', [RescueController::class, 'store'])->name('rescue.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
});

Route::get('/parts', [PartController::class, 'index'])->name('parts');
Route::get('/parts/{part}', [PartController::class, 'show'])->name('parts.show');
Route::get('/rescue', [RescueController::class, 'index'])->name('rescue');
Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
Route::post('/assistant', [AssistantController::class, 'ask'])->name('assistant.ask');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/cars', [ProfileController::class, 'storeCar'])->name('profile.cars');
    Route::get('/my-bookings', [MyRequestsController::class, 'index'])->name('my-bookings');
});

Route::middleware(['auth', 'role:provider'])->group(function () {
    Route::get('/provider', [ProviderController::class, 'dashboard'])->name('provider.dashboard');
    Route::post('/provider/services', [ProviderController::class, 'storeService'])->name('provider.services.store');
    Route::post('/provider/bookings/{booking}/status', [ProviderController::class, 'bookingStatus'])->name('provider.bookings.status');
    Route::post('/provider/rescues/{rescue}/status', [ProviderController::class, 'rescueStatus'])->name('provider.rescues.status');

    Route::get('/supplier', [SupplierController::class, 'dashboard'])->name('supplier.dashboard');
    Route::post('/supplier/parts', [SupplierController::class, 'storePart'])->name('supplier.parts.store');
    Route::post('/supplier/parts/{part}/availability', [SupplierController::class, 'partAvailability'])->name('supplier.parts.availability');
    Route::post('/supplier/orders/{order}/status', [SupplierController::class, 'orderStatus'])->name('supplier.orders.status');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/providers/{provider}/status', [AdminController::class, 'providerStatus'])->name('providers.status');
    Route::post('/complaints/{complaint}', [AdminController::class, 'complaintUpdate'])->name('complaints.update');
    Route::post('/reviews/{review}', [AdminController::class, 'reviewStatus'])->name('reviews.status');
    Route::post('/users/{user}/status', [AdminController::class, 'userStatus'])->name('users.status');
    Route::get('/export/{type}', [AdminController::class, 'export'])->name('export');
});
