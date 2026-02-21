<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GreetingController;
use App\Http\Controllers\PersonController;

Route::get('/', function () {
    return view('welcome');
});

// 文字列を返すルート
Route::get('/hello', function () {
    return 'Hello, Laravel!';
});

// Viewを返すルート
Route::get('/greet', function () {
    return view('greet', ['name' => 'World']);
});

// 人と挨拶のページ
Route::get('/greeting', function () {
    $person = [
        'name' => '田中 太郎',
        'age'  => 30,
        'from' => '東京',
    ];
    return view('greeting', compact('person'));
});

// persons 一覧・追加・削除
Route::get('/persons', [PersonController::class, 'index'])->name('persons.index');
Route::post('/persons', [PersonController::class, 'store'])->name('persons.store');
Route::delete('/persons/{person}', [PersonController::class, 'destroy'])->name('persons.destroy');

// greetings 一覧・追加・削除
Route::get('/greetings', [GreetingController::class, 'index'])->name('greetings.index');
Route::post('/greetings', [GreetingController::class, 'store'])->name('greetings.store');
Route::delete('/greetings/{greeting}', [GreetingController::class, 'destroy'])->name('greetings.destroy');
