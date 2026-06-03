<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ContactController;
use App\Models\Event;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::get('/landing', function () {
        $totalEvents = Event::count();

        $upcomingEvents = Event::orderBy('date', 'asc')
            ->take(4)
            ->get()
            ->map(fn($e) => [
                'title'  => $e->title,
                'date'   => $e->date->toDateString(),
                'venue'  => $e->venue,
                'status' => $e->status ?? 'soon',
                'time'   => $e->time,
            ])
            ->toArray();

        $categories = ['music', 'tech', 'arts', 'food', 'business', 'wellness', 'sports'];
        $categoryCounts = collect($categories)
            ->mapWithKeys(fn($cat) => [$cat => Event::where('category', $cat)->count()])
            ->toArray();

        return view('landing', compact('totalEvents', 'upcomingEvents', 'categoryCounts'));
    })->name('landing');

    Route::get('/users', [DashboardController::class, 'index'])->name('users.index');
    Route::post('/users', [DashboardController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [DashboardController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [DashboardController::class, 'destroy'])->name('users.destroy');

    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile',                [ProfileController::class, 'show'])->name('profile.show');
Route::put('/profile',                [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password',       [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::post('/profile/avatar',        [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
Route::delete('/profile/avatar',      [ProfileController::class, 'resetAvatar'])->name('profile.avatar.reset');
Route::get('/avatars/{filename}',     [ProfileController::class, 'serveAvatar'])->name('avatar.serve')->where('filename', '.+');
 
});