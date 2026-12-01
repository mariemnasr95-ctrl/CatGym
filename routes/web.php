<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminExpenseController;
use App\Http\Controllers\AdminSalaryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DietPlanController;
use App\Http\Controllers\CoachClassController;
use App\Http\Controllers\CoachEarningsController;
use App\Http\Controllers\DirectChatController;
use App\Http\Controllers\TipController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::view('/', 'home')->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'role:coach,admin'])->get('/coach', fn () => 'Zone coach');
Route::middleware('auth')->get('/client', fn () => 'Zone client');

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::post('/plans/{plan}/subscribe', [PlanController::class, 'subscribe'])->name('plans.subscribe');
    Route::delete('/subscriptions/{subscription}', [PlanController::class, 'cancel'])->name('subscriptions.cancel');
    Route::post('/classes/{gymClass}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/classes/{gymClass}/review', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/classes/{gymClass}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

Route::get('/classes', [GymClassController::class, 'index'])->name('classes.index');
Route::get('/classes/{gymClass}', [GymClassController::class, 'show'])->name('classes.show');
Route::get('/coaches', [CoachController::class, 'index'])->name('coaches.index');
Route::get('/coaches/{coach}', [CoachController::class, 'show'])->name('coaches.show');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

Route::middleware('auth')->group(function () {
    Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
    Route::get('/consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/messages', [ConsultationController::class, 'message'])->name('consultations.message');
});

Route::middleware(['auth', 'role:client,coach'])->post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');

Route::middleware(['auth', 'role:coach,client'])->prefix('chat')->name('chat.')->group(function () {
    Route::get('/', [ChatController::class, 'show'])->name('show');
    Route::get('/messages', [ChatController::class, 'poll'])->name('poll');
    Route::post('/', [ChatController::class, 'send'])->name('send');
});

// Direct chat coach <-> client
Route::middleware(['auth', 'role:coach,client'])->prefix('messages')->name('direct.')->group(function () {
    Route::get('/', [DirectChatController::class, 'index'])->name('index');
    Route::get('/{user}', [DirectChatController::class, 'show'])->name('show');
    Route::get('/{user}/poll', [DirectChatController::class, 'poll'])->name('poll');
    Route::post('/{user}', [DirectChatController::class, 'send'])->name('send');
});

Route::middleware(['auth', 'role:coach'])->prefix('diet')->name('diet.')->group(function () {
    Route::get('/create', [DietPlanController::class, 'create'])->name('create');
    Route::post('/', [DietPlanController::class, 'store'])->name('store');
    Route::get('/{dietPlan}/edit', [DietPlanController::class, 'edit'])->name('edit');
    Route::put('/{dietPlan}', [DietPlanController::class, 'update'])->name('update');
    Route::delete('/{dietPlan}', [DietPlanController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/diet', [DietPlanController::class, 'index'])->name('diet.index');
    Route::get('/diet/{dietPlan}', [DietPlanController::class, 'show'])->name('diet.show');
});

Route::middleware(['auth', 'role:coach'])->prefix('coach')->name('coach.')->group(function () {
    Route::get('/classes/create', [CoachClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [CoachClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{gymClass}/edit', [CoachClassController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{gymClass}', [CoachClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{gymClass}', [CoachClassController::class, 'destroy'])->name('classes.destroy');
    Route::get('/earnings', [CoachEarningsController::class, 'index'])->name('earnings');
});

Route::middleware(['auth', 'role:client'])
    ->post('/coaches/{coach}/tip', [TipController::class, 'store'])
    ->name('tips.store');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::patch('/consultations/{consultation}/decision', [ConsultationController::class, 'decide'])->name('consultations.decide');

    Route::get('/chat', [ChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat/{user}', [ChatController::class, 'adminThread'])->name('chat.show');
    Route::get('/chat/{user}/messages', [ChatController::class, 'adminPoll'])->name('chat.poll');
    Route::post('/chat/{user}', [ChatController::class, 'adminSend'])->name('chat.send');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/salaries', [AdminSalaryController::class, 'index'])->name('salaries.index');
    Route::put('/salaries/{coach}', [AdminSalaryController::class, 'update'])->name('salaries.update');
    Route::post('/salaries/{coach}/pay', [AdminSalaryController::class, 'pay'])->name('salaries.pay');

    Route::get('/expenses', [AdminExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [AdminExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expense-categories', [AdminExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    Route::delete('/expenses/{expense}', [AdminExpenseController::class, 'destroy'])->name('expenses.destroy');
});

require __DIR__.'/auth.php';
