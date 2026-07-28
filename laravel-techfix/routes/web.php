<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Technician\TechnicianController;

/* ─── Public ──────────────────────────────────────────────── */
Route::get('/', [HomeController::class, 'index'])->name('home');

/* ─── Auth ────────────────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class,   'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class,   'login']);
    Route::get('/register', [RegisterController::class,'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class,'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/* ─── Admin ───────────────────────────────────────────────── */
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {
    Route::get('/dashboard',                       [AdminController::class,'dashboard'])->name('dashboard');

    // Technicians
    Route::get('/technicians',                     [AdminController::class,'technicians'])->name('technicians');
    Route::get('/technicians/pending',             [AdminController::class,'pendingTechnicians'])->name('technicians.pending');
    Route::get('/technicians/{technician}',        [AdminController::class,'viewTechnician'])->name('technicians.view');
    Route::post('/technicians/{technician}/verify',[AdminController::class,'verifyTechnician'])->name('technicians.verify');
    Route::post('/technicians/{technician}/suspend',[AdminController::class,'suspendTechnician'])->name('technicians.suspend');

    // Clients
    Route::get('/clients',                         [AdminController::class,'clients'])->name('clients');
    Route::get('/clients/{client}',                [AdminController::class,'viewClient'])->name('clients.view');

    // Users
    Route::post('/users/{user}/block',             [AdminController::class,'blockUser'])->name('users.block');
    Route::delete('/users/{user}',                 [AdminController::class,'deleteUser'])->name('users.delete');

    // Bookings, Payments, Reviews, Settings
    Route::get('/bookings',                        [AdminController::class,'bookings'])->name('bookings');
    Route::get('/payments',                        [AdminController::class,'payments'])->name('payments');
    Route::get('/reviews',                         [AdminController::class,'reviews'])->name('reviews');
    Route::post('/reviews/{review}/toggle',        [AdminController::class,'toggleReview'])->name('reviews.toggle');
    Route::get('/settings',                        [AdminController::class,'settings'])->name('settings');
});

/* ─── Client ──────────────────────────────────────────────── */
Route::prefix('client')->name('client.')->middleware(['auth','client'])->group(function () {
    Route::get('/dashboard',                       [ClientController::class,'dashboard'])->name('dashboard');
    Route::get('/technicians',                     [ClientController::class,'technicians'])->name('technicians');
    Route::get('/technicians/{technician}',        [ClientController::class,'viewTechnician'])->name('technicians.view');
    Route::get('/book/{technician}/{service}',     [ClientController::class,'bookingForm'])->name('book');
    Route::post('/bookings',                       [ClientController::class,'storeBooking'])->name('bookings.store');
    Route::get('/bookings',                        [ClientController::class,'bookings'])->name('bookings');
    Route::get('/bookings/{booking}',              [ClientController::class,'showBooking'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel',      [ClientController::class,'cancelBooking'])->name('bookings.cancel');
    Route::get('/bookings/{booking}/review',       [ClientController::class,'reviewForm'])->name('review.form');
    Route::post('/bookings/{booking}/review',      [ClientController::class,'storeReview'])->name('review.store');
    Route::get('/bookings/{booking}/payment',      [ClientController::class,'paymentPage'])->name('payment');
    Route::post('/bookings/{booking}/payment',     [ClientController::class,'processPayment'])->name('payment.process');
    
    // Devis (Quote) Management
    Route::get('/devis',                           [ClientController::class,'myDevis'])->name('devis.index');
    Route::get('/devis/{devis}',                   [ClientController::class,'showDevis'])->name('devis.show');
    Route::post('/devis/{devis}/accept',           [ClientController::class,'acceptDevis'])->name('devis.accept');
    Route::post('/devis/{devis}/reject',           [ClientController::class,'rejectDevis'])->name('devis.reject');
    Route::post('/devis/{devis}/modify',           [ClientController::class,'requestDevisModification'])->name('devis.modify');
    
    // Work Completion & Direct Payment
    Route::post('/bookings/{booking}/confirm-work',[ClientController::class,'confirmWorkCompletion'])->name('bookings.confirm-work');
    Route::get('/bookings/{booking}/direct-payment',[ClientController::class,'directPaymentPage'])->name('bookings.direct-payment');
    Route::post('/bookings/{booking}/direct-payment',[ClientController::class,'recordDirectPayment'])->name('bookings.record-payment');
    
    // Refunds
    Route::get('/refunds',                         [ClientController::class,'refundsIndex'])->name('refunds.index');
    Route::get('/refunds/{refund}',                [ClientController::class,'refundShow'])->name('refunds.show');
    Route::get('/bookings/{booking}/refund',       [ClientController::class,'refundForm'])->name('refunds.form');
    Route::post('/bookings/{booking}/refund',      [ClientController::class,'storeRefund'])->name('refunds.store');
    Route::delete('/refunds/{refund}',             [ClientController::class,'cancelRefund'])->name('refunds.cancel');
});


/* ─── Technician ──────────────────────────────────────────── */
Route::prefix('technician')->name('technician.')->middleware(['auth','technician'])->group(function () {
    Route::get('/dashboard',                       [TechnicianController::class,'dashboard'])->name('dashboard');
    Route::get('/profile/edit',                    [TechnicianController::class,'editProfile'])->name('profile.edit');
    Route::put('/profile',                         [TechnicianController::class,'updateProfile'])->name('profile.update');
    Route::get('/services',                        [TechnicianController::class,'services'])->name('services');
    Route::post('/services',                       [TechnicianController::class,'storeService'])->name('services.store');
    Route::put('/services/{service}',              [TechnicianController::class,'updateService'])->name('services.update');
    Route::delete('/services/{service}',           [TechnicianController::class,'deleteService'])->name('services.delete');
    Route::get('/bookings',                        [TechnicianController::class,'bookings'])->name('bookings');
    Route::get('/bookings/{booking}',              [TechnicianController::class,'viewBooking'])->name('bookings.show');
    Route::post('/bookings/{booking}/status',      [TechnicianController::class,'updateBookingStatus'])->name('bookings.status');
    Route::get('/earnings',                        [TechnicianController::class,'earnings'])->name('earnings');
    
    // Devis (Quote) Management
    Route::get('/devis',                           [TechnicianController::class,'myDevis'])->name('devis.index');
    Route::get('/bookings/{booking}/devis/create', [TechnicianController::class,'createDevisForm'])->name('devis.create');
    Route::post('/bookings/{booking}/devis',       [TechnicianController::class,'storeDevis'])->name('devis.store');
    Route::get('/devis/{devis}',                   [TechnicianController::class,'showDevis'])->name('devis.show');
    Route::get('/devis/{devis}/edit',              [TechnicianController::class,'editDevisForm'])->name('devis.edit');
    Route::put('/devis/{devis}',                   [TechnicianController::class,'updateDevis'])->name('devis.update');
    
    // Work Completion
    Route::post('/bookings/{booking}/complete-work',[TechnicianController::class,'markWorkCompleted'])->name('bookings.complete-work');
    
    // Subscription Management
    Route::get('/subscription',                    [TechnicianController::class,'subscriptionStatus'])->name('subscription.status');
    Route::get('/subscription/plans',              [TechnicianController::class,'subscriptionPlans'])->name('subscription.plans');
    Route::post('/subscription/purchase',          [TechnicianController::class,'purchaseSubscription'])->name('subscription.purchase');
    Route::get('/subscription/payment/{subscription}',[TechnicianController::class,'subscriptionPaymentForm'])->name('subscription.payment');
    Route::post('/subscription/payment/{subscription}',[TechnicianController::class,'processSubscriptionPayment'])->name('subscription.payment.process');
});
