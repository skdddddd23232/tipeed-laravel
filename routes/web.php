<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('announcements', AnnouncementController::class)->except(['show', 'edit', 'update']);
    Route::resource('calendar', CalendarController::class)->except(['show', 'edit', 'update']);
    Route::resource('communities', CommunityController::class)->except(['edit', 'update', 'destroy']);
    Route::post('/communities/{community}/join', [CommunityController::class, 'join'])->name('communities.join');

    Route::get('/feed', [ThreadController::class, 'index'])->name('feed.index');
    Route::post('/feed', [ThreadController::class, 'store'])->name('feed.store');
    Route::post('/feed/{thread}/vote', [ThreadController::class, 'vote'])->name('feed.vote');
    Route::post('/feed/{thread}/comment', [ThreadController::class, 'comment'])->name('feed.comment');
    Route::delete('/feed/{thread}', [ThreadController::class, 'destroy'])->name('feed.destroy');

    Route::resource('tickets', TicketController::class)->except(['edit']);
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/status', [TicketController::class, 'status'])->name('tickets.status');

    Route::resource('reports', ReportController::class)->except(['edit', 'update']);
    Route::post('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/course-chats', [ChatController::class, 'index'])->name('course-chats.index');
    Route::post('/course-chats', [ChatController::class, 'store'])->name('course-chats.store');
    Route::get('/course-chats/{chat}', [ChatController::class, 'show'])->name('course-chats.show');
    Route::post('/course-chats/{chat}/message', [ChatController::class, 'message'])->name('course-chats.message');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
});
