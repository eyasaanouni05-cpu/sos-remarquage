<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TowingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| GENERIC DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->isClient()) {
        return redirect()->route('client.dashboard');
    } elseif ($user->isTowing()) {
        return redirect()->route('towing.dashboard');
    } elseif ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    abort(403, 'Accès non autorisé');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| CLIENT ROUTES
|--------------------------------------------------------------------------
*/
// Apply middleware directly to the dashboard route per Laravel 11+ guidelines
Route::get('/client/dashboard', [ClientController::class, 'dashboard'])
    ->middleware(['auth', 'role:client'])
    ->name('client.dashboard');

// Group other client routes (keeps middleware application centralized for them)
Route::middleware(['auth', 'role:client'])->group(function () {

    Route::get('/client/map', [ClientController::class, 'map'])
        ->name('client.map');

    Route::get('/client/history', [ClientController::class, 'history'])
        ->name('client.history');

    Route::get('/client/nearby-towing', [ClientController::class, 'getNearbyTowing'])
        ->name('client.nearby-towing');

    Route::post('/client/create-intervention', [ClientController::class, 'createIntervention'])
        ->name('client.create-intervention');

    Route::get('/client/track/{id}', [ClientController::class, 'trackIntervention'])
        ->name('client.track');

    Route::get('/client/intervention-status/{id}', [ClientController::class, 'getInterventionStatus'])
        ->name('client.intervention-status');

    Route::post('/client/rate-intervention/{id}', [ClientController::class, 'rateIntervention'])
        ->name('client.rate');

    Route::post('/client/intervention/{id}/pay', [ClientController::class, 'payIntervention'])
        ->name('client.pay');

    Route::get('/client/profile', [ClientController::class, 'profile'])
        ->name('client.profile');

    Route::post('/client/profile', [ClientController::class, 'updateProfile'])
        ->name('client.profile.update');
});

/*
|--------------------------------------------------------------------------
| TOWING ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:towing'])->group(function () {

    Route::get('/towing/dashboard', [TowingController::class, 'dashboard'])
        ->name('towing.dashboard');

    Route::post('/towing/toggle-availability', [TowingController::class, 'toggleAvailability'])
        ->name('towing.toggle-availability');

    Route::get('/towing/interventions', [TowingController::class, 'interventions'])
        ->name('towing.interventions');

    Route::post('/towing/accept/{id}', [TowingController::class, 'acceptIntervention'])
        ->name('towing.accept');

    Route::post('/towing/reject/{id}', [TowingController::class, 'rejectIntervention'])
        ->name('towing.reject');

    Route::post('/towing/update-status/{id}', [TowingController::class, 'updateInterventionStatus'])
        ->name('towing.update-status');

    Route::get('/towing/profile', [TowingController::class, 'profile'])
        ->name('towing.profile');

    Route::post('/towing/profile', [TowingController::class, 'updateProfile'])
        ->name('towing.profile.update');

    Route::get('/towing/earnings', [TowingController::class, 'earnings'])
        ->name('towing.earnings');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    Route::post('/admin/update-commission', [AdminController::class, 'updateCommission'])
        ->name('admin.update-commission');
    Route::get('/admin/towing-profiles', [AdminController::class, 'manageTowingProfiles'])
        ->name('admin.towing-profiles');
    Route::post('/admin/towing-profiles/{id}/verify', [AdminController::class, 'verifyTowingProfile'])
        ->name('admin.towing-profiles.verify');
    Route::post('/admin/towing-profiles/{id}/reject', [AdminController::class, 'rejectTowingProfile'])
        ->name('admin.towing-profiles.reject');
});

/*
|--------------------------------------------------------------------------
| PROFILE & CHAT (shared)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Chat Routes
    Route::get('/intervention/{id}/chat/messages', [ChatController::class, 'getMessages'])
        ->name('intervention.chat.messages');
    Route::post('/intervention/{id}/chat/send', [ChatController::class, 'sendMessage'])
        ->name('intervention.chat.send');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';