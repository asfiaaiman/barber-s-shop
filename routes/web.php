<?php

use App\Models\{
    Service,
    Setting,
    User,
};

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    BookingController,
};
Route::get('/', function () {
    $barbers = User::where('role', 'barber')
        ->select('id', 'name', 'email', 'phone')
        ->get();

    $services = Service::active()
        ->ordered()
        ->get();

    // Get hero settings from database
    $heroContent = [
        'heading' => Setting::get('hero_heading', 'Modern Cuts.'),
        'heading_highlight' => Setting::get('hero_heading_highlight', 'Classic Style.'),
        'description' => Setting::get('hero_description', 'Premium barber experience for men who care about detail.'),
        'button_text' => Setting::get('hero_button_text', 'Book Appointment'),
        'button_link' => Setting::get('hero_button_link', '#contact'),
    ];

    // Get footer settings from database
    $footerSettings = Setting::getFooterSettings();

    return view('home', [
        'barbers' => $barbers,
        'services' => $services,
        'heroContent' => $heroContent,
        'footerSettings' => $footerSettings,
    ]);
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Booking routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/book/available-slots', [BookingController::class, 'getAvailableSlots'])->name('booking.available-slots');
});

require __DIR__.'/barber.php';
require __DIR__.'/admin.php';
require __DIR__.'/settings.php';
