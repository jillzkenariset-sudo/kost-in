<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KostController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem KOSTIN (User & Admin)
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. SISI USER - LANDING PAGE, CARI & DETAIL KOST
// =========================================================================
Route::get('/', [KostController::class, 'index'])->name('home');
Route::get('/cari', [KostController::class, 'explore'])->name('explore');
Route::get('/kost/{id}', [KostController::class, 'show'])->name('kost.detail');

// Auth User
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =========================================================================
// 2. SISI USER - PORTAL BOOKING, RIWAYAT & PROFIL (Auth Required)
// =========================================================================
Route::middleware(['auth'])->group(function () {
    // Booking & Pembayaran
    Route::get('/booking/{kost_id}/review', [KostController::class, 'reviewBooking'])->name('booking.review');
    Route::post('/booking/{kost_id}', [KostController::class, 'storeBooking'])->name('booking.store');
    Route::post('/booking/{booking_id}/cancel', [UserController::class, 'cancelBooking'])->name('booking.cancel');
    Route::get('/payment/{booking_id}', [PaymentController::class, 'showPayment'])->name('payment.show');
    Route::post('/payment/{booking_id}/process', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/success/{id}', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

    // Riwayat Booking & Profil
    Route::get('/booking-saya', [UserController::class, 'myBookings'])->name('user.bookings');
    Route::get('/booking-saya/status-poll', [UserController::class, 'checkBookingStatusPoll'])->name('user.bookings.poll');
    Route::post('/booking/{booking_id}/auto-cancel', [UserController::class, 'autoCancelExpiredBooking'])->name('booking.auto-cancel');
    Route::get('/profil', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profil', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/profil/verify-ktp-password', [UserController::class, 'verifyKtpPassword'])->name('user.profile.verify-ktp');

    // Rating & Ulasan Kost
    Route::post('/kost/{id}/review', [KostController::class, 'storeReview'])->name('kost.review.store');

    // Chat Pengelola / CS
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/send-ajax', [ChatController::class, 'sendAjax'])->name('chat.send.ajax');
    Route::get('/chat/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::post('/chat/typing', [ChatController::class, 'typing'])->name('chat.typing');
});

// =========================================================================
// 3. SISI ADMIN - URL KHUSUS & KEAMANAN ROLE ADMIN
// =========================================================================
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin Protected Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Redirect /admin ke /admin/dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // 1. Kelola Kost (CRUD)
    Route::get('/kosts', [AdminController::class, 'indexKosts'])->name('kosts.index');
    Route::get('/kosts/create', [AdminController::class, 'createKost'])->name('kosts.create');
    Route::post('/kosts', [AdminController::class, 'storeKost'])->name('kosts.store');
    Route::get('/kosts/{id}/edit', [AdminController::class, 'editKost'])->name('kosts.edit');
    Route::put('/kosts/{id}', [AdminController::class, 'updateKost'])->name('kosts.update');
    Route::delete('/kosts/{id}', [AdminController::class, 'destroyKost'])->name('kosts.destroy');

    // 2. Kelola Kategori (CRUD)
    Route::get('/kategori', [AdminController::class, 'indexCategories'])->name('categories.index');
    Route::post('/kategori', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/kategori/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    // 3. Kelola Pesanan (List, Detail, Ubah Status, Hapus)
    Route::get('/pesanan', [AdminController::class, 'indexBookings'])->name('bookings.index');
    Route::get('/pesanan/{id}', [AdminController::class, 'showBooking'])->name('bookings.show');
    Route::post('/pesanan/{id}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.update-status');
    Route::delete('/pesanan/{id}', [AdminController::class, 'destroyBooking'])->name('bookings.destroy');

    // 4. Kelola User (List, Detail, Nonaktifkan/Aktifkan)
    Route::get('/users', [AdminController::class, 'indexUsers'])->name('users.index');
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');
    Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');

    // 5. Pesan / Chat Pengguna (Admin Chat)
    Route::get('/chat/{user_id?}', [ChatController::class, 'adminIndex'])->name('chat.index');
    Route::post('/chat/{user_id}/send-ajax', [ChatController::class, 'adminSendAjax'])->name('chat.send.ajax');
    Route::get('/chat/{user_id}/poll', [ChatController::class, 'adminPoll'])->name('chat.poll');
    Route::post('/chat/{user_id}/typing', [ChatController::class, 'adminTyping'])->name('chat.typing');

    // 6. Laporan (Pesanan, Pendapatan, Export)
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports.index');
    Route::get('/laporan/export', [AdminController::class, 'exportReport'])->name('reports.export');

    // 7. Kelola Ulasan & Rating Kost
    Route::get('/ulasan', [AdminController::class, 'indexReviews'])->name('reviews.index');
    Route::post('/ulasan/{id}/reply', [AdminController::class, 'replyReview'])->name('reviews.reply');
    Route::delete('/ulasan/{id}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');

    // 8. Notifikasi Sistem
    Route::get('/notifikasi', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifikasi/read-all', [AdminController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    // 8. Pengaturan Sistem
    Route::get('/pengaturan', [AdminController::class, 'settings'])->name('settings');
    Route::post('/pengaturan', [AdminController::class, 'saveSettings'])->name('settings.save');

    // 9. Profil Admin & Keamanan
    Route::get('/profil', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profil', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profil/password', [AdminController::class, 'updatePassword'])->name('profile.password');
});