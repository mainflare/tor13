<?php

use App\Http\Middleware\LocaleFromUrl;
use Illuminate\Support\Facades\Route;

$webRoutes = function () {
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/tours', [App\Http\Controllers\ToursController::class, 'index'])->name('tours.index');
    Route::get('/tours/{slug}', [App\Http\Controllers\ToursController::class, 'show'])->name('tours.show');
    Route::view('/why-sunraa-tours', 'why-us')->name('why-us.index');

    // Search Route
    Route::get('/search', [App\Http\Controllers\SearchController::class, 'search'])->name('search');

    // Blog Routes
    Route::get('/blogs', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

    // Contact Form Routes
    Route::get('/contact-us', [App\Http\Controllers\ContactFormController::class, 'index'])->name('contact.index');
    Route::post('/contact-form', [App\Http\Controllers\ContactFormController::class, 'store'])->name('contact-form.store');
    Route::get('/api/countries', [App\Http\Controllers\TailorTourController::class, 'getCountries'])->name('contact.countries');

    // Trip Form Routes
    Route::get('/api/tours-list', [App\Http\Controllers\TripFormController::class, 'getTours'])->name('trip-form.tours');
    Route::post('/trip-form', [App\Http\Controllers\TripFormController::class, 'store'])->name('trip-form.store');

    // Tailor Tour Routes
    Route::get('/tailor-tour', [App\Http\Controllers\TailorTourController::class, 'index'])->name('tailor-tour.index');
    Route::post('/tailor-tour', [App\Http\Controllers\TailorTourController::class, 'submit'])->name('tailor-tour.submit');

    // Confirmation Page
    Route::view('/confirmation', 'confirmation')->name('confirmation');
};

// Get supported locales excluding default
$locales = config('localization.supported_locales', []);
$defaultLocale = config('localization.default_locale', 'en');
$otherLocales = array_diff(array_keys($locales), [$defaultLocale]);
$localePattern = implode('|', $otherLocales);

// Localized Routes (e.g. /ar/...)
if (! empty($otherLocales)) {
    Route::group([
        'prefix' => '{locale}',
        'where' => ['locale' => $localePattern],
        'middleware' => [LocaleFromUrl::class],
        'as' => 'localized.',
    ], $webRoutes);
}

// Default Routes (e.g. /...)
Route::group([
    'middleware' => [LocaleFromUrl::class],
], $webRoutes);
