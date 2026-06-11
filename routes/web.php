<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\ViagesController;
use App\Http\Controllers\PagosController;
use App\Http\Controllers\DocumentosController;

// Redirigir raíz al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    // Login
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Las credenciales no son válidas.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    })->name('login.store');

    // Registro
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', function (Request $request) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create($data);
        Auth::login($user);

        $request->session()->regenerate();
        return redirect()->route('dashboard');
    })->name('register.store');
});

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leads
    Route::prefix('leads')->name('leads.')->group(function () {
        Route::get('kanban', [LeadsController::class, 'kanban'])->name('kanban');
        Route::post('kanban-update', [LeadsController::class, 'kanbanUpdate'])->name('kanban.update');
    });
    Route::resource('leads', LeadsController::class);

    // Viajes
    Route::prefix('viajes')->name('viajes.')->group(function () {
        Route::get('calendar', [ViagesController::class, 'calendar'])->name('calendar');
        Route::get('calendar-data', [ViagesController::class, 'calendarData'])->name('calendar.data');
    });
    Route::resource('viajes', ViagesController::class);

    // Pagos
    Route::resource('pagos', PagosController::class);

    // Documentos
    Route::resource('documentos', DocumentosController::class);

    // Notificaciones
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', function () {
            return view('notifications.index');
        })->name('index');
        Route::post('/{id}/read', function ($id) {
            $notification = Auth::user()->notifications()->findOrFail($id);
            $notification->markAsRead();
            return response()->json(['success' => true]);
        })->name('read');
        Route::post('/read-all', function () {
            Auth::user()->unreadNotifications->markAsRead();
            return response()->json(['success' => true]);
        })->name('readAll');
    });
});
