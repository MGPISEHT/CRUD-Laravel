<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherContrller;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Support\Facades\Route;

Route::resource('student', StudentController::class);
Route::resource('teacher', TeacherContrller::class);



Route::get('/', function () {
    return view('dashboard', [
        'totalStudent' => Student::count(),
        'recentStudent' => Student::orderBy('id', 'desc')->take(5)->get(),
        'totalTeacher' => Teacher::count(),
        'recentTeacher' => Teacher::orderBy('id', 'desc')->take(5)->get(),
    ]);
})->name('dashboard');
