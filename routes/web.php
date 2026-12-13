<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('students', StudentController::class);
});

Route::get('/dashboard', function () {
    $totalStudents = \App\Models\Student::count();

    $maleStudents = \App\Models\Student::where('gender', 'Laki-laki')->count();

    $femaleStudents = \App\Models\Student::where('gender', 'Perempuan')->count();

    return view('dashboard', compact(
        'totalStudents',
        'maleStudents',
        'femaleStudents'
    ));
})->name('dashboard');

require __DIR__.'/auth.php';
