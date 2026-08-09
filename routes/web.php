<?php

use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\AdmissionFormController;
use App\Http\Controllers\Frontend\BankFormController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NoticeController;
use App\Http\Controllers\Frontend\TrainerApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('courses', [CourseController::class, 'index'])->name('courses');
Route::get('courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

Route::get('about', [AboutController::class, 'index'])->name('about');
Route::get('gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('notice', [NoticeController::class, 'index'])->name('notice');
Route::get('events', [EventController::class, 'index'])->name('events');
Route::get('contact', [ContactController::class, 'index'])->name('contact');

Route::get('admission', [AdmissionFormController::class, 'create'])->name('front.forms.admission');
Route::post('admission', [AdmissionFormController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('front.forms.admission.store');

Route::get('trainer-form', [TrainerApplicationController::class, 'create'])->name('front.forms.trainer');
Route::post('trainer-form', [TrainerApplicationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('front.forms.trainer.store');

Route::get('bank-information', [BankFormController::class, 'create'])->name('front.forms.bank');
Route::post('bank-information', [BankFormController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('front.forms.bank.store');

require __DIR__.'/auth.php';
require __DIR__.'/app.php';
