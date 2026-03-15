<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('pages.landing-page', ['title' => 'Landing Page']);
})->name('landing-page');


// STUDENT ROLE
Route::get('/dashboard-user', function () {
    return view('pages.student.dashboard.index', ['title' => 'Student Dashboard']);
})->name('dashboard');

// ASPIRATIONS
Route::get('/aspirations-student', function () {
    return view('pages.student.aspirations.index', ['title' => 'Aspirations']);
})->name('aspirations');

Route::get('/aspirations-student/create', function () {
    return view('pages.student.aspirations.create', ['title' => 'Create Aspiration']);
})->name('aspiration.create');

Route::get('/aspirations-student/detail', function () {
    return view('pages.student.aspirations.show', ['title' => 'Detail Aspiration']);
})->name('aspiration.show');


// STUDENTS
Route::get('/students', function () {
    return view('pages.admin.students.index', ['title' => 'Students']);
})->name('students');

Route::get('/students/add', function () {
    return view('pages.admin.students.add', ['title' => 'Add Student']);
})->name('student.add');

Route::get('/students/edit', function () {
    return view('pages.admin.students.edit', ['title' => 'Edit Student']);
})->name('student.edit');


// ROMBELS
Route::get('/rombels', function () {
    return view('pages.admin.rombels.index', ['title' => 'Rombels']);
})->name('rombels');

Route::get('/rombels/add', function () {
    return view('pages.admin.rombels.add', ['title' => 'Add Rombel']);
})->name('rombel.add');

Route::get('/rombels/edit', function () {
    return view('pages.admin.rombels.edit', ['title' => 'Edit Rombel']);
})->name('rombel.edit');


// RAYONS
Route::get('/rayons', function () {
    return view('pages.admin.rayons.index', ['title' => 'Rayons']);
})->name('rayons');

Route::get('/rayons/add', function () {
    return view('pages.admin.rayons.add', ['title' => 'Add Rayon']);
})->name('rayon.add');

Route::get('/rayons/edit', function () {
    return view('pages.admin.rayons.edit', ['title' => 'Edit Rayon']);
})->name('rayon.edit');


// CATEGORIES
Route::get('/categories', function() {
    return view('pages.admin.categories.index', ['title' => 'Categories']);
})->name('categories');

Route::get('/categories/add', function() {
    return view('pages.admin.categories.add', ['title' => 'Add Category']);
})->name('category.add');

Route::get('/categories/edit', function() {
    return view('pages.admin.categories.edit', ['title' => 'Edit Category']);
})->name('category.edit');


// ASPIRATIONS
Route::get('/aspirations', function () {
    return view('pages.admin.aspirations.index', ['title' => 'Aspirations']);
})->name('aspirations');

Route::get('/aspirations-detail', function () {
    return view('pages.admin.aspirations.detail', ['title' => 'Aspiration Detail']);
})->name('aspiration.detail');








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






















