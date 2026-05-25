<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Petugas\BookController as PetugasBookController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\LoanAdminController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\AdminController;

/*
|--------------------------------------------------------------------------
| LANDING
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLoginPost'])->name('admin.login.post');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logoutPage'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'checkEmail'])->name('forgot.check');

Route::get('/reset-password/{email}', [AuthController::class, 'resetPassword'])->name('reset.password');
Route::post('/reset-password/{email}', [AuthController::class, 'updatePassword'])->name('reset.update');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/user', [AuthController::class, 'userPage'])->name('user');

Route::get('/buku', [BookUserController::class, 'index'])->name('buku');
Route::get('/buku/detail/{book}', [BookUserController::class, 'show'])->name('buku.detail');

Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('profile');

Route::post('/loan/store', [LoanController::class, 'store'])
    ->middleware('auth')
    ->name('loan.store');
Route::post('/loan/{loan}/confirm', [LoanController::class, 'confirm'])->name('loan.confirm');

Route::post('/loans/{loan}/return-request', [LoanController::class, 'requestReturn'])
    ->middleware('auth')
    ->name('loans.return.request');

Route::get('/reviews/{loan}/create', [ReviewController::class, 'create'])
    ->name('reviews.create');

Route::post('/reviews/{loan}', [ReviewController::class, 'store'])
    ->name('reviews.store');

Route::post('/wishlist/{book}', [WishlistController::class, 'toggle'])
    ->name('wishlist.toggle');

Route::get('/wishlist', [WishlistController::class, 'index'])
    ->name('wishlist.index');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN BUKU
|--------------------------------------------------------------------------
*/

Route::get('/admin/books', [BookController::class, 'index'])
    ->name('admin.books.index');

Route::get('/admin/books/print', [BookController::class, 'print'])
    ->name('admin.books.print');

Route::get('/admin/books/create', [BookController::class, 'create'])
    ->name('admin.books.create');

Route::post('/admin/books', [BookController::class, 'store'])
    ->name('admin.books.store');

Route::get('/admin/books/{book}', [BookController::class, 'show'])
    ->name('admin.books.show');

Route::get('/admin/books/{book}/edit', [BookController::class, 'edit'])
    ->name('admin.books.edit');

Route::put('/admin/books/{book}', [BookController::class, 'update'])
    ->name('admin.books.update');

/*
|--------------------------------------------------------------------------
| ADMIN GENRE
|--------------------------------------------------------------------------
*/

Route::post('/admin/genres/store', [GenreController::class, 'store'])
    ->name('admin.genres.store');

Route::delete('/admin/genres/{genre}', [GenreController::class, 'destroy'])
    ->name('admin.genres.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN PEMINJAMAN & PENGEMBALIAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/loans', [LoanAdminController::class, 'index'])
    ->name('admin.loans.index');

Route::post('/admin/loans/{loan}/approve', [LoanAdminController::class, 'approve'])
    ->name('admin.loans.approve');

Route::post('/admin/loans/{loan}/reject', [LoanAdminController::class, 'reject'])
    ->name('admin.loans.reject');

Route::post('/admin/loans/{loan}/borrowed', [LoanAdminController::class, 'borrowed'])
    ->name('admin.loans.borrowed');

Route::post('/admin/loans/{loan}/cancel', [LoanAdminController::class, 'cancel'])
    ->name('admin.loans.cancel');

Route::get('/admin/loans/print', [LoanAdminController::class, 'print'])
    ->name('admin.loans.print');

Route::get('/admin/returns', [LoanAdminController::class, 'returns'])
    ->name('admin.returns.index');

Route::get('/admin/returns/print', [LoanAdminController::class, 'printReturns'])
    ->name('admin.returns.print');

Route::patch('/admin/returns/{loan}/approve', [LoanAdminController::class, 'approveReturn'])
    ->name('admin.returns.approve');

Route::patch('/admin/returns/{loan}/reject', [LoanAdminController::class, 'rejectReturn'])
    ->name('admin.returns.reject');

/*
|--------------------------------------------------------------------------
| ADMIN USER
|--------------------------------------------------------------------------
*/

Route::get('/admin/users', [UserAdminController::class, 'index'])
    ->name('admin.users.index');

Route::get('/admin/users/print', [UserAdminController::class, 'print'])
    ->name('admin.users.print');

Route::delete('/admin/users/{user}', [UserAdminController::class, 'destroy'])
    ->name('admin.users.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/admin/petugas', [PetugasController::class, 'index'])
    ->name('admin.petugas.index');

Route::get('/admin/petugas/tambah', [PetugasController::class, 'create'])
    ->name('admin.petugas.create');

Route::post('/admin/petugas', [PetugasController::class, 'store'])
    ->name('admin.petugas.store');

Route::get('/admin/petugas/print', [PetugasController::class, 'print'])
    ->name('admin.petugas.print');

Route::get('/admin/petugas/{id}/edit', [PetugasController::class, 'edit'])
    ->name('admin.petugas.edit');

Route::put('/admin/petugas/{id}', [PetugasController::class, 'update'])
    ->name('admin.petugas.update');

Route::delete('/admin/petugas/{id}', [PetugasController::class, 'destroy'])
    ->name('admin.petugas.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN DATA ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    Route::get('/admin-data', [AdminController::class, 'index'])->name('admin.data.index');
    Route::get('/admin-data/tambah', [AdminController::class, 'create'])->name('admin.data.create');
    Route::post('/admin-data', [AdminController::class, 'store'])->name('admin.data.store');
    Route::get('/admin-data/{id}/edit', [AdminController::class, 'edit'])->name('admin.data.edit');
    Route::put('/admin-data/{id}', [AdminController::class, 'update'])->name('admin.data.update');
    Route::delete('/admin-data/{id}', [AdminController::class, 'destroy'])->name('admin.data.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN REVIEW
|--------------------------------------------------------------------------
*/

Route::delete('/admin/reviews/{review}', [BookController::class, 'destroyReview'])
    ->name('admin.reviews.destroy');

/*
|--------------------------------------------------------------------------
| PETUGAS DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/petugas', [DashboardController::class, 'petugas'])->name('petugas.dashboard');

/*
|--------------------------------------------------------------------------
| PETUGAS PEMINJAMAN & PENGEMBALIAN
|--------------------------------------------------------------------------
*/

Route::get('/petugas/loans', [LoanAdminController::class, 'index'])
    ->name('petugas.loans.index');

Route::post('/petugas/loans/{loan}/approve', [LoanAdminController::class, 'approve'])
    ->name('petugas.loans.approve');

Route::post('/petugas/loans/{loan}/reject', [LoanAdminController::class, 'reject'])
    ->name('petugas.loans.reject');

Route::post('/petugas/loans/{loan}/borrowed', [LoanAdminController::class, 'borrowed'])
    ->name('petugas.loans.borrowed');

Route::post('/petugas/loans/{loan}/cancel', [LoanAdminController::class, 'cancel'])
    ->name('petugas.loans.cancel');

Route::get('/petugas/loans/print', [LoanAdminController::class, 'print'])
    ->name('petugas.loans.print');

Route::get('/petugas/returns', [LoanAdminController::class, 'returns'])
    ->name('petugas.returns.index');

Route::patch('/petugas/returns/{loan}/approve', [LoanAdminController::class, 'approveReturn'])
    ->name('petugas.returns.approve');

Route::patch('/petugas/returns/{loan}/reject', [LoanAdminController::class, 'rejectReturn'])
    ->name('petugas.returns.reject');

Route::post('/petugas/genres/store', [GenreController::class, 'store'])
    ->name('petugas.genres.store');

Route::delete('/petugas/reviews/{review}', [BookController::class, 'destroyReview'])
    ->name('petugas.reviews.destroy');

Route::get('/petugas/users', [UserAdminController::class, 'index'])
    ->name('petugas.users.index');

Route::get('/petugas/users/print', [UserAdminController::class, 'print'])
    ->name('petugas.users.print');

Route::delete('/petugas/users/{user}', [UserAdminController::class, 'destroy'])
    ->name('petugas.users.destroy');

/*
|--------------------------------------------------------------------------
| PETUGAS BUKU
|--------------------------------------------------------------------------
*/

Route::get('/petugas/books', [PetugasBookController::class, 'index'])
    ->name('petugas.books.index');

Route::get('/petugas/books/create', [PetugasBookController::class, 'create'])
    ->name('petugas.books.create');

Route::post('/petugas/books', [BookController::class, 'store'])
    ->name('petugas.books.store');

Route::get('/petugas/books/{book}/edit', [PetugasBookController::class, 'edit'])
    ->name('petugas.books.edit');

Route::match(['put', 'patch'], '/petugas/books/{book}', [PetugasBookController::class, 'update'])
    ->name('petugas.books.update');

Route::get('/petugas/books/{book}', [PetugasBookController::class, 'show'])
    ->name('petugas.books.show');
