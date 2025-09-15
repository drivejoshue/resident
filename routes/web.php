<?php

use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// Auth / perfiles
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Guardia
use App\Http\Controllers\GuardScanPage;
use App\Http\Controllers\ScanController;

// CRUDs admin
use App\Http\Controllers\AreaController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\DeviceController;

// Credenciales / media
use App\Http\Controllers\Admin\ResidentCredentialController;
use App\Http\Controllers\Admin\CredentialMediaController;

// Bitácora
use App\Http\Controllers\AccessEventController;

// Settings
use App\Http\Controllers\SettingsController;

use Illuminate\Http\Request;
use App\Models\Resident;

/*
|--------------------------------------------------------------------------
| Patrones globales (evitan conflictos /create vs /{id})
|--------------------------------------------------------------------------
*/
Route::pattern('resident', '[0-9]+');
Route::pattern('area', '[0-9]+');
Route::pattern('device', '[0-9]+');
Route::pattern('credential', '[0-9A-HJKMNP-TV-Z]{26}');
Route::pattern('ulid', '[0-9A-HJKMNP-TV-Z]{26}');

/*
|--------------------------------------------------------------------------
| Público
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

Route::get('/qr/{text}', function (string $text) {
    $svg = QrCode::format('svg')->size(280)->margin(1)->generate($text);
    return response($svg)->header('Content-Type','image/svg+xml');
})->name('qr.test');

/*
|--------------------------------------------------------------------------
| Registro (opcional si no es demo)
|--------------------------------------------------------------------------
*/
if (!config('app.demo')) {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
}

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    // Solo redirige al escáner si es VIGILANTE (admin se queda en dashboard)
    if ($user && method_exists($user,'isVigilante') && $user->isVigilante()) {
        return redirect()->route('guard.scan');
    }
    return view('dashboard');
})->middleware(['auth:web','verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Perfil del usuario autenticado
|--------------------------------------------------------------------------
*/
Route::middleware('auth:web')->group(function () {
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth:web','ensure.guard'])->group(function () {
    Route::get('/guard/scan', \App\Http\Controllers\GuardScanPage::class)->name('guard.scan');

    Route::post('/api/scan', [\App\Http\Controllers\ScanController::class,'scan'])
        ->middleware(['throttle:scan','device.link'])
        ->name('api.scan');

    Route::get('/guard/events', [\App\Http\Controllers\AccessEventController::class,'indexGuard'])
        ->name('guard.events.index');
});

// API búsqueda residentes (guardia o admin)
Route::middleware(['auth:web','ensure.guard'])
    ->get('/api/residents/search', function (\Illuminate\Http\Request $request) {
        // ... tu handler actual ...
    })->name('api.residents.search');

// Administración (admin): rutas explícitas
Route::middleware(['auth:web','ensure.admin'])->group(function () {
    // Residents
    Route::get   ('/residents',                 [\App\Http\Controllers\ResidentController::class, 'index'])->name('residents.index');
    Route::get   ('/residents/create',          [\App\Http\Controllers\ResidentController::class, 'create'])->name('residents.create');
    Route::post  ('/residents',                 [\App\Http\Controllers\ResidentController::class, 'store'])->name('residents.store');
    Route::get   ('/residents/{resident}/edit', [\App\Http\Controllers\ResidentController::class, 'edit'])->name('residents.edit')->whereNumber('resident');
    Route::put   ('/residents/{resident}',      [\App\Http\Controllers\ResidentController::class, 'update'])->name('residents.update')->whereNumber('resident');
    Route::patch ('/residents/{resident}',      [\App\Http\Controllers\ResidentController::class, 'update'])->name('residents.update.patch')->whereNumber('resident');
    Route::delete('/residents/{resident}',      [\App\Http\Controllers\ResidentController::class, 'destroy'])->name('residents.destroy')->whereNumber('resident');

    // Areas
    Route::get   ('/areas',                 [\App\Http\Controllers\AreaController::class, 'index'])->name('areas.index');
    Route::get   ('/areas/create',          [\App\Http\Controllers\AreaController::class, 'create'])->name('areas.create');
    Route::post  ('/areas',                 [\App\Http\Controllers\AreaController::class, 'store'])->name('areas.store');
    Route::get   ('/areas/{area}/edit',     [\App\Http\Controllers\AreaController::class, 'edit'])->name('areas.edit')->whereNumber('area');
    Route::put   ('/areas/{area}',          [\App\Http\Controllers\AreaController::class, 'update'])->name('areas.update')->whereNumber('area');
    Route::patch ('/areas/{area}',          [\App\Http\Controllers\AreaController::class, 'update'])->name('areas.update.patch')->whereNumber('area');
    Route::delete('/areas/{area}',          [\App\Http\Controllers\AreaController::class, 'destroy'])->name('areas.destroy')->whereNumber('area');

    // Devices
    Route::get   ('/devices',                 [\App\Http\Controllers\DeviceController::class, 'index'])->name('devices.index');
    Route::get   ('/devices/create',          [\App\Http\Controllers\DeviceController::class, 'create'])->name('devices.create');
    Route::post  ('/devices',                 [\App\Http\Controllers\DeviceController::class, 'store'])->name('devices.store');
    Route::get   ('/devices/{device}/edit',   [\App\Http\Controllers\DeviceController::class, 'edit'])->name('devices.edit')->whereNumber('device');
    Route::put   ('/devices/{device}',        [\App\Http\Controllers\DeviceController::class, 'update'])->name('devices.update')->whereNumber('device');
    Route::patch ('/devices/{device}',        [\App\Http\Controllers\DeviceController::class, 'update'])->name('devices.update.patch')->whereNumber('device');
    Route::delete('/devices/{device}',        [\App\Http\Controllers\DeviceController::class, 'destroy'])->name('devices.destroy')->whereNumber('device');

    // Credenciales
    Route::post('/residents/{resident}/credentials', [\App\Http\Controllers\Admin\ResidentCredentialController::class, 'store'])
        ->name('residents.credentials.store')->whereNumber('resident');
    Route::post('/credentials/{credential}/revoke',  [\App\Http\Controllers\Admin\ResidentCredentialController::class, 'revoke'])
        ->name('credentials.revoke')->where('credential','[0-9A-HJKMNP-TV-Z]{26}');
    Route::post('/credentials/{credential}/activate',[\App\Http\Controllers\Admin\ResidentCredentialController::class, 'activate'])
        ->name('credentials.activate')->where('credential','[0-9A-HJKMNP-TV-Z]{26}');

    // Media QR
    Route::get('/admin/credential/{ulid}/svg',  [\App\Http\Controllers\Admin\CredentialMediaController::class, 'svg'])
        ->name('admin.credential.svg')->where('ulid','[0-9A-HJKMNP-TV-Z]{26}');
    Route::get('/admin/credential/{ulid}/card.pdf', [\App\Http\Controllers\Admin\CredentialMediaController::class, 'cardPdf'])
        ->name('admin.credential.card')->where('ulid','[0-9A-HJKMNP-TV-Z]{26}');

    // Settings
    Route::get ('/settings', [\App\Http\Controllers\SettingsController::class,'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class,'store'])->name('settings.store');

    // Bitácora admin
    Route::get('/events', [\App\Http\Controllers\AccessEventController::class,'indexAdmin'])->name('events.index');

  
});

/*
|--------------------------------------------------------------------------
| Auth scaffolding
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
