<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RayonController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\StudentController;
// use App\Http\Controllers\Admin\AspirationController;
use App\Http\Controllers\Student\AspirationController;
use App\Http\Controllers\Admin\AspirationResponseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.landing-page', ['title' => 'Landing Page']);
})->name('landing-page');

// ADMIN
// Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
Route::name('admin.')->group(function () {
    Route::resource('rombels', RombelController::class);
    Route::resource('rayons', RayonController::class);
    Route::resource('students', StudentController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('aspirations', AspirationController::class);
    Route::post('aspiration/{aspiration}/response', [AspirationResponseController::class, 'store'])->name('aspiration.response.store');
});
Route::get('aspirations/show', function() {
    return view('pages.student.aspirations.show');
});

// STUDENT
Route::name('student.')->group(function () {
    Route::resource('aspirations', AspirationController::class);
});

// STUDENT ROLE
Route::get('/dashboard-user', function () {
    return view('pages.student.dashboard.index', ['title' => 'Student Dashboard']);
})->name('dashboard');

// ASPIRATIONS
// Route::get('/aspirations-student', function () {
//     return view('pages.student.aspirations.index', ['title' => 'Aspirations']);
// })->name('aspirations');

// Route::get('/aspirations-student/create', function () {
//     return view('pages.student.aspirations.create', ['title' => 'Create Aspiration']);
// })->name('aspiration.create');

// Route::get('/aspirations-student/detail', function () {
//     return view('pages.student.aspirations.show', ['title' => 'Detail Aspiration']);
// })->name('aspiration.show');








// BELUM KEPAKE

// dashboard pages
Route::get('/dashboard', function () {
    return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
})->name('dashboard');

// calender pages
Route::get('/calendar', function () {
    return view('pages.calender', ['title' => 'Calendar']);
})->name('calendar');

// profile pages
Route::get('/profile', function () {
    return view('pages.profile', ['title' => 'Profile']);
})->name('profile');

// form pages
Route::get('/form-elements', function () {
    return view('pages.form.form-elements', ['title' => 'Users']);
})->name('form-elements');

//  pages
// Route::get('/basic-tables', function () {
    //     return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
// })->name('basic-tables');

// pages

Route::get('/blank', function () {
    return view('pages.blank', ['title' => 'Blank']);
})->name('blank');

// error pages
Route::get('/error-404', function () {
    return view('pages.errors.error-404', ['title' => 'Error 404']);
})->name('error-404');

// chart pages
Route::get('/line-chart', function () {
    return view('pages.chart.line-chart', ['title' => 'Line Chart']);
})->name('line-chart');

Route::get('/bar-chart', function () {
    return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
})->name('bar-chart');


// authentication pages
Route::get('/signin', function () {
    return view('pages.auth.signin', ['title' => 'Sign In']);
})->name('signin');

Route::get('/signup', function () {
    return view('pages.auth.signup', ['title' => 'Sign Up']);
})->name('signup');

// ui elements pages
Route::get('/alerts', function () {
    return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
})->name('alerts');

Route::get('/avatars', function () {
    return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
})->name('avatars');

Route::get('/badge', function () {
    return view('pages.ui-elements.badges', ['title' => 'Badges']);
})->name('badges');

Route::get('/buttons', function () {
    return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
})->name('buttons');

Route::get('/image', function () {
    return view('pages.ui-elements.images', ['title' => 'Images']);
})->name('images');

Route::get('/videos', function () {
    return view('pages.ui-elements.videos', ['title' => 'Videos']);
})->name('videos');
