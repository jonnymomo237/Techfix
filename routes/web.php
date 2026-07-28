<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Technician\TechnicianController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Language Switcher
Route::get('/locale/{locale}', [LocaleController::class, 'setLocale'])->name('locale.set');

// Welcome & public browse
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/technicians', [HomeController::class, 'browseTechnicians'])->name('technicians.browse');

// Dashboard (after login) — redirect by role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isTechnician()) {
        return redirect()->route('technician.dashboard');
    }
    return redirect()->route('client.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    // Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Technician Management
    Route::get('/technicians', [App\Http\Controllers\Admin\AdminController::class, 'technicians'])->name('technicians');
    Route::get('/technicians/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingTechnicians'])->name('technicians.pending');
    Route::post('/technicians/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveTechnician'])->name('technicians.approve');
    Route::post('/technicians/{id}/suspend', [App\Http\Controllers\Admin\AdminController::class, 'suspendTechnician'])->name('technicians.suspend');
    Route::post('/technicians/{id}/activate', [App\Http\Controllers\Admin\AdminController::class, 'activateTechnician'])->name('technicians.activate');
    Route::delete('/technicians/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteTechnician'])->name('technicians.delete');
    Route::get('/technicians/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewTechnician'])->name('technicians.view');
    
    // Client Management
    Route::get('/clients', [App\Http\Controllers\Admin\AdminController::class, 'clients'])->name('clients');
    Route::get('/clients/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewClient'])->name('clients.view');
    Route::post('/clients/{id}/block', [App\Http\Controllers\Admin\AdminController::class, 'blockClient'])->name('clients.block');
    Route::post('/clients/{id}/unblock', [App\Http\Controllers\Admin\AdminController::class, 'unblockClient'])->name('clients.unblock');
    Route::delete('/clients/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteClient'])->name('clients.delete');
    
    // Booking Management
    Route::get('/bookings', [App\Http\Controllers\Admin\AdminController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewBooking'])->name('bookings.view');
    Route::put('/bookings/{id}/status', [App\Http\Controllers\Admin\AdminController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::post('/bookings/{id}/cancel', [App\Http\Controllers\Admin\AdminController::class, 'cancelBooking'])->name('bookings.cancel');
    
    // Payment Management
    Route::get('/payments', [App\Http\Controllers\Admin\AdminController::class, 'payments'])->name('payments');
    Route::get('/commissions', [App\Http\Controllers\Admin\AdminController::class, 'commissions'])->name('commissions');
    
    // Review Management
    Route::get('/reviews', [App\Http\Controllers\Admin\AdminController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/reviews/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteReview'])->name('reviews.delete');
    
    // Statistics & Reports
    Route::get('/statistics', [App\Http\Controllers\Admin\AdminController::class, 'statistics'])->name('statistics');
    Route::get('/export-report', [App\Http\Controllers\Admin\AdminController::class, 'exportReport'])->name('export');
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('settings.update');
});
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Role-Based Dashboards (after login)
Route::middleware(['auth'])->group(function () {
// ==================== ADMIN ROUTES ====================
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Technician Management
    Route::get('/technicians', [App\Http\Controllers\Admin\AdminController::class, 'technicians'])->name('technicians');
    Route::get('/technicians/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingTechnicians'])->name('technicians.pending');
    Route::get('/technicians/approved', [App\Http\Controllers\Admin\AdminController::class, 'approvedTechnicians'])->name('technicians.approved');
    Route::get('/technicians/suspended', [App\Http\Controllers\Admin\AdminController::class, 'suspendedTechnicians'])->name('technicians.suspended');
    Route::get('/technicians/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewTechnician'])->name('technicians.view');
    Route::post('/technicians/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveTechnician'])->name('technicians.approve');
    Route::post('/technicians/{id}/suspend', [App\Http\Controllers\Admin\AdminController::class, 'suspendTechnician'])->name('technicians.suspend');
    Route::post('/technicians/{id}/activate', [App\Http\Controllers\Admin\AdminController::class, 'activateTechnician'])->name('technicians.activate');
    Route::delete('/technicians/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteTechnician'])->name('technicians.delete');
    
    // Client Management
    Route::get('/clients', [App\Http\Controllers\Admin\AdminController::class, 'clients'])->name('clients');
    Route::get('/clients/active', [App\Http\Controllers\Admin\AdminController::class, 'activeClients'])->name('clients.active');
    Route::get('/clients/blocked', [App\Http\Controllers\Admin\AdminController::class, 'blockedClients'])->name('clients.blocked');
    Route::get('/clients/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewClient'])->name('clients.view');
    Route::post('/clients/{id}/block', [App\Http\Controllers\Admin\AdminController::class, 'blockClient'])->name('clients.block');
    Route::post('/clients/{id}/unblock', [App\Http\Controllers\Admin\AdminController::class, 'unblockClient'])->name('clients.unblock');
    Route::delete('/clients/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteClient'])->name('clients.delete');
    
    // Booking Management
    Route::get('/bookings', [App\Http\Controllers\Admin\AdminController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingBookings'])->name('bookings.pending');
    Route::get('/bookings/confirmed', [App\Http\Controllers\Admin\AdminController::class, 'confirmedBookings'])->name('bookings.confirmed');
    Route::get('/bookings/in-progress', [App\Http\Controllers\Admin\AdminController::class, 'inProgressBookings'])->name('bookings.in-progress');
    Route::get('/bookings/completed', [App\Http\Controllers\Admin\AdminController::class, 'completedBookings'])->name('bookings.completed');
    Route::get('/bookings/cancelled', [App\Http\Controllers\Admin\AdminController::class, 'cancelledBookings'])->name('bookings.cancelled');
    Route::get('/bookings/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewBooking'])->name('bookings.view');
    Route::put('/bookings/{id}/status', [App\Http\Controllers\Admin\AdminController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::post('/bookings/{id}/cancel', [App\Http\Controllers\Admin\AdminController::class, 'cancelBooking'])->name('bookings.cancel');
    
    // Payment Management
    Route::get('/payments', [App\Http\Controllers\Admin\AdminController::class, 'payments'])->name('payments');
    Route::get('/payments/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingPayments'])->name('payments.pending');
    Route::get('/payments/completed', [App\Http\Controllers\Admin\AdminController::class, 'completedPayments'])->name('payments.completed');
    Route::get('/payments/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewPayment'])->name('payments.view');
    Route::get('/commissions', [App\Http\Controllers\Admin\AdminController::class, 'commissions'])->name('commissions');

    // Refund Management
    Route::get('/refunds', [App\Http\Controllers\Admin\AdminController::class, 'refunds'])->name('refunds');
    Route::get('/refunds/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingRefunds'])->name('refunds.pending');
    Route::get('/refunds/approved', [App\Http\Controllers\Admin\AdminController::class, 'approvedRefunds'])->name('refunds.approved');
    Route::get('/refunds/completed', [App\Http\Controllers\Admin\AdminController::class, 'completedRefunds'])->name('refunds.completed');
    Route::get('/refunds/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewRefund'])->name('refunds.view');
    Route::post('/refunds/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveRefund'])->name('refunds.approve');
    Route::post('/refunds/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectRefund'])->name('refunds.reject');
    Route::post('/refunds/{id}/complete', [App\Http\Controllers\Admin\AdminController::class, 'completeRefund'])->name('refunds.complete');
    Route::delete('/refunds/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteRefund'])->name('refunds.delete');

    // Subscription Management
    Route::get('/subscriptions', [App\Http\Controllers\Admin\AdminController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/subscriptions/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingSubscriptions'])->name('subscriptions.pending');
    Route::get('/subscriptions/active', [App\Http\Controllers\Admin\AdminController::class, 'activeSubscriptions'])->name('subscriptions.active');
    Route::get('/subscriptions/expired', [App\Http\Controllers\Admin\AdminController::class, 'expiredSubscriptions'])->name('subscriptions.expired');
    Route::get('/subscriptions/{id}', [App\Http\Controllers\Admin\AdminController::class, 'viewSubscription'])->name('subscriptions.view');
    Route::post('/subscriptions/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveSubscription'])->name('subscriptions.approve');
    Route::post('/subscriptions/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectSubscription'])->name('subscriptions.reject');
    Route::post('/subscriptions/{id}/extend', [App\Http\Controllers\Admin\AdminController::class, 'extendSubscription'])->name('subscriptions.extend');
    Route::delete('/subscriptions/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteSubscription'])->name('subscriptions.delete');
    
    // Review Management
    Route::get('/reviews', [App\Http\Controllers\Admin\AdminController::class, 'reviews'])->name('reviews');
    Route::get('/reviews/pending', [App\Http\Controllers\Admin\AdminController::class, 'pendingReviews'])->name('reviews.pending');
    Route::get('/reviews/approved', [App\Http\Controllers\Admin\AdminController::class, 'approvedReviews'])->name('reviews.approved');
    Route::post('/reviews/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::delete('/reviews/{id}', [App\Http\Controllers\Admin\AdminController::class, 'deleteReview'])->name('reviews.delete');
    
    // Statistics & Reports
    Route::get('/statistics', [App\Http\Controllers\Admin\AdminController::class, 'statistics'])->name('statistics');
    Route::get('/statistics/revenue', [App\Http\Controllers\Admin\AdminController::class, 'revenueStats'])->name('statistics.revenue');
    Route::get('/statistics/bookings', [App\Http\Controllers\Admin\AdminController::class, 'bookingStats'])->name('statistics.bookings');
    Route::get('/export-report', [App\Http\Controllers\Admin\AdminController::class, 'exportReport'])->name('export');
    Route::get('/export/{type}', [App\Http\Controllers\Admin\AdminController::class, 'exportSpecific'])->name('export.specific');
    
    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('settings.update');
    Route::post('/settings/commission', [App\Http\Controllers\Admin\AdminController::class, 'updateCommission'])->name('settings.commission');
});
    /* ─── Technician Dashboard ─────────────────────────────── */
    Route::prefix('technician')->name('technician.')->middleware('technician')->group(function () {
        Route::get('/dashboard', [TechnicianController::class, 'dashboard'])->name('dashboard');
        Route::get('/open-jobs', [TechnicianController::class, 'openJobs'])->name('open.jobs');
        Route::get('/profile/edit', [TechnicianController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [TechnicianController::class, 'updateProfile'])->name('profile.update');
        Route::get('/services', [TechnicianController::class, 'services'])->name('services');
        Route::post('/services', [TechnicianController::class, 'storeService'])->name('services.store');
        Route::put('/services/{service}', [TechnicianController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{service}', [TechnicianController::class, 'deleteService'])->name('services.delete');
        Route::get('/bookings', [TechnicianController::class, 'bookings'])->name('bookings');
        Route::post('/bookings/{booking}/status', [TechnicianController::class, 'updateBookingStatus'])->name('bookings.status');
        Route::get('/earnings', [TechnicianController::class, 'earnings'])->name('earnings');
        
        // Job Requests & Quotes
        Route::get('/jobs/available', [App\Http\Controllers\JobRequestController::class, 'index'])->name('jobs.available');
        Route::resource('devis', App\Http\Controllers\DevisController::class)
            ->parameters(['devis' => 'devis']);
        Route::post('/devis/{devis}/accept', [App\Http\Controllers\DevisController::class, 'accept'])->name('devis.accept');
        Route::post('/devis/{devis}/reject', [App\Http\Controllers\DevisController::class, 'reject'])->name('devis.reject');
        // Portfolio management for technicians
        Route::resource('portfolio', App\Http\Controllers\Technician\PortfolioController::class)->only(['index','create','store','edit','update','destroy']);
    });

    /* ─── Client Dashboard ─────────────────────────────────── */
    Route::prefix('client')->name('client.')->middleware('client')->group(function () {
        Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
        Route::get('/technicians', [ClientController::class, 'technicians'])->name('technicians');
        Route::get('/technicians/{technician}', [ClientController::class, 'viewTechnician'])->name('technicians.view');
        Route::get('/book/{technician}/{service}', [ClientController::class, 'bookingForm'])->name('book');
        Route::post('/bookings', [ClientController::class, 'storeBooking'])->name('bookings.store');
        Route::get('/bookings', [ClientController::class, 'bookings'])->name('bookings');
        Route::post('/bookings/{booking}/cancel', [ClientController::class, 'cancelBooking'])->name('bookings.cancel');
        Route::get('/bookings/{booking}/review', [ClientController::class, 'reviewForm'])->name('review.form');
        Route::post('/bookings/{booking}/review', [ClientController::class, 'storeReview'])->name('review.store');
        Route::get('/bookings/{booking}/payment', [ClientController::class, 'paymentPage'])->name('payment');
        Route::post('/bookings/{booking}/payment', [ClientController::class, 'processPayment'])->name('payment.process');
        
        // Job Requests & Quotes
        Route::resource('job-requests', App\Http\Controllers\JobRequestController::class);
        Route::post('/job-requests/{jobRequest}/cancel', [App\Http\Controllers\JobRequestController::class, 'cancel'])->name('job-requests.cancel');
        Route::get('/devis', [App\Http\Controllers\DevisController::class, 'indexAsClient'])->name('devis.index');
        Route::post('/devis/{devis}/accept', [App\Http\Controllers\DevisController::class, 'accept'])->name('devis.accept');
        Route::post('/devis/{devis}/reject', [App\Http\Controllers\DevisController::class, 'reject'])->name('devis.reject');
        Route::post('/devis/{devis}/modify', [App\Http\Controllers\DevisController::class, 'modify'])->name('devis.modify');
    });

    // Shared Routes for Authenticated Users
    Route::middleware('auth')->group(function () {
        // Messages
        Route::get('/messages', [App\Http\Controllers\MessageController::class, 'inbox'])->name('messages.inbox');
        Route::get('/messages/{userId}', [App\Http\Controllers\MessageController::class, 'conversation'])->name('messages.conversation');
        Route::post('/messages', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');
        Route::post('/messages/{message}/read', [App\Http\Controllers\MessageController::class, 'markAsRead'])->name('messages.read');
        
        // Job Completion
        Route::get('/bookings/{booking}/completion', [App\Http\Controllers\JobCompletionController::class, 'show'])->name('job-completions.show');
        Route::post('/bookings/{booking}/confirm-technician', [App\Http\Controllers\JobCompletionController::class, 'confirmTechnician'])->name('job-completions.confirm-technician');
        Route::post('/bookings/{booking}/confirm-client', [App\Http\Controllers\JobCompletionController::class, 'confirmClient'])->name('job-completions.confirm-client');
        
        // Devis (Shared show route for both clients and technicians)
        Route::get('/devis/{devis}', [App\Http\Controllers\DevisController::class, 'show'])->name('devis.show');
    });

// Public: technician portfolio view for clients
Route::get('/technicians/{technician}/portfolio', [App\Http\Controllers\PortfolioController::class, 'show'])->name('client.technician.portfolio');


    Route::get('/notifications', function () {
        $user = auth()->user();
        if (request('api')) {
            return response()->json([
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
        }
        $unread = $user->unreadNotifications()->latest()->get();
        $read = $user->readNotifications()->latest()->get();
        return view('notifications.index', compact('unread', 'read'));
    })->name('notifications.index');

    Route::post('/notifications/{id}/read', function ($id) {
        $user = auth()->user();
        $notification = $user->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back();
    })->name('notifications.read');

// Admin API Routes (for AJAX)
Route::middleware(['auth'])->prefix('admin/api')->group(function () {
    Route::get('/stats', function () {
        $users = App\Models\User::all();
        $technicians = App\Models\User::where('role', 'technician')->get();
        $bookings = []; // Add Booking model later
        
        return response()->json([
            'users' => $users,
            'technicians' => $technicians,
            'bookings' => $bookings
        ]);
    });
});
});

// Home route (after login redirect)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Auth routes (login, register, logout)
require __DIR__.'/auth.php';