<?php

use App\Http\Controllers\Panel\AuthController;
use App\Http\Controllers\Panel\BookingController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\FlightController;
use App\Http\Controllers\Panel\ToursController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\SettingsController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/auth/login');

Route::prefix('admin')
    ->as('admin.')
    ->group(function () {

        // Authentication Routes
        Route::prefix('auth')
            ->as('auth.')
            ->controller(AuthController::class)
            ->group(function () {

                Route::get('login', 'index')->name('login');
                Route::post('login', 'store')->name('login.store');
                Route::delete('logout', 'logout')
                    ->middleware('user-logged-in')
                    ->name('logout');
            });

        // Protected Routes
        Route::middleware('user-logged-in')->group(function () {

            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::get('settings', [SettingsController::class, 'index'])->name('settings');
            Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

            // Dashboard
            Route::get('/', [DashboardController::class, 'index'])
                ->name('dashboard');

            // Flights
            Route::prefix('flights')
                ->as('flights.')
                ->controller(FlightController::class)
                ->group(function () {

                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');

                    Route::prefix('{flight}')
                        ->as('flight.')
                        ->group(function () {

                            Route::get('edit', 'edit')->name('edit');
                            Route::put('update', 'update')->name('update');
                            Route::delete('destroy', 'destroy')->name('destroy');
                            Route::get('show', 'show')->name('show');

                        });
                });
            Route::prefix('tours')
                ->as('tours.')
                ->controller(ToursController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');

                    Route::prefix('{tours}')
                        ->as('tours.')
                        ->group(function () {

                            Route::get('edit', 'edit')->name('edit');
                            Route::put('update', 'update')->name('update');
                            Route::delete('destroy', 'destroy')->name('destroy');
                            Route::get('show', 'show')->name('show');

                        });
                });
            Route::prefix('bookings')
                ->as('bookings.')
                ->controller(BookingController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');
                    Route::prefix('{booking}')
                        ->as('booking.')
                        ->group(function () {
                            Route::get('edit', 'edit')->name('edit');
                            Route::put('update', 'update')->name('update');
                            Route::delete('destroy', 'destroy')->name('destroy');
                            Route::get('show', 'show')->name('show');
                        });
                });
        });
    });
