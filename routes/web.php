<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;

// 書籍一覧
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// 書籍登録（検証用）
Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

// 書籍登録処理（検証用・保存しない）
Route::post('/books', function () {
    abort(501, '書籍登録処理は未実装です。');
})->name('books.store');

// 書籍詳細画面（検証用）
Route::get('/books/{book}', [BookController::class, 'show'])
    ->name('books.show');

// 書籍編集画面（検証用）
Route::get('/books/{book}/edit', [BookController::class, 'edit'])
    ->name('books.edit');

// 書籍更新処理（検証用・DB更新なし）
Route::match(['PUT', 'PATCH'], '/books/{book}', function () {
    abort(501, '書籍更新処理は未実装です。');
})->name('books.update');


// ジャンル一覧（検証用）
Route::get('/genres', [GenreController::class, 'index'])
    ->name('genres.index');

// ジャンル登録画面（検証用）
Route::get('/genres/create', [GenreController::class, 'create'])
    ->name('genres.create');

// ジャンル登録処理（検証用・保存しない）
Route::post('/genres', function () {
    abort(501, 'ジャンル登録処理は未実装です。');
})->name('genres.store');

// ジャンル編集画面（検証用）
Route::get('/genres/{genre}/edit', [GenreController::class, 'edit'])
    ->name('genres.edit');

// ジャンル更新処理（検証用）
Route::match(['PUT', 'PATCH'], '/genres/{genre}', function () {
    abort(501, 'ジャンル更新処理は未実装です。');
})->name('genres.update');

// ランキング（検証用）
Route::get('/ranking', [RankingController::class, 'index'])
    ->name('ranking.index');

// お気に入り一覧（検証用）
Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index');

// ログイン画面（検証用）
Route::view('/login', 'auth.login')
    ->name('login');

// 会員登録画面（検証用）
Route::view('/register', 'auth.register')
    ->name('register');

// レビュー編集画面（検証用）
Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
    ->name('reviews.edit');

// レビュー更新処理（検証用・DB更新なし）
Route::match(['PUT', 'PATCH'], '/reviews/{review}', function () {
    abort(501, 'レビュー更新処理は未実装です。');
})->name('reviews.update');