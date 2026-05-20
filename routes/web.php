<?php

use App\Http\Controllers\Admin\AdminApplicationController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Application\ApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Course\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Review\ReviewController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::get('/', [HomeController::class, 'index'])->name('index');

// Регистрация
Route::controller(RegisterController::class)->prefix('/register')->name('register.')->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
});

// Курсы
Route::controller(CourseController::class)->prefix('/courses')->name('courses.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{course}/create', 'create')->name('create');
});

// Вход в систему и выход
Route::controller(LoginController::class)->prefix('/login')->name('login.')->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::delete('/destroy', 'destroy')->name('destroy')->middleware(['is_auth']);
});

// Защищенные маршруты
Route::middleware(['is_auth'])->group(function () {

    Route::prefix('/courses/{course}')->group(function () {
        // Заявки пользователя
        Route::controller(ApplicationController::class)->prefix('/applications')->name('application.')->group(function () {
            Route::post('/store', 'store')->name('store');
            Route::delete('/destroy', 'destroy')->name('destroy');
        });

        // Отзывы
        Route::controller(ReviewController::class)->prefix('/reviews')->name('review.')->group(function () {
            Route::post('/store', 'store')->name('store');
            Route::delete('/{review}/destroy', 'destroy')->name('destroy');
        });
    });


    // Админ-панель
    Route::middleware(['is_admin'])->prefix('/admin')->name('admin.')->group(function () {
        // Главная страница
        Route::get('/', AdminHomeController::class)->name('index');
        // Управление заявками пользователей
        Route::controller(AdminApplicationController::class)->prefix('/applications')->name('applications.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{application}/update', 'update')->name('update');
        });
    });
});
