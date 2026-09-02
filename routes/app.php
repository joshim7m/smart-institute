<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeBankInformationController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ExpenseCategoryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\InstituteBankInformationController;
use App\Http\Controllers\Admin\InstituteController;
use App\Http\Controllers\Admin\InstituteLegalDocumentController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\Admin\StudentAdmissionFormController;
use App\Http\Controllers\Admin\StudentBankInformationController;
use App\Http\Controllers\Admin\StudentBankInformationFormController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TradeController;
use App\Http\Controllers\Admin\TradeDetailController;
use App\Http\Controllers\Admin\TrainerBankInformationController;
use App\Http\Controllers\Admin\TrainerCertificateController;
use App\Http\Controllers\Admin\TrainerController;
use App\Http\Controllers\Admin\TrainerDashboardController;
use App\Http\Controllers\Admin\TrainerFormController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebCourseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('app')->name('app.')->group(function () {
    Route::get('/', function () {
        return redirect()->route(Auth::user()->user_type === 'trainer' ? 'app.trainer.dashboard' : 'app.dashboard');
    });

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('permission:admin')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ── Academic ──────────────────────────────────────────────
        Route::resource('trades', TradeController::class)->middleware('can:trades.view');
        Route::resource('trades.detail', TradeDetailController::class)->only(['index', 'store', 'update'])->middleware('can:trades.view');

        Route::resource('trainers', TrainerController::class)->middleware('can:trainers.view');
        Route::resource('trainers.certificates', TrainerCertificateController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('can:trainers.view');
        Route::resource('trainers.bank', TrainerBankInformationController::class)->only(['index', 'create', 'store', 'update'])->middleware('can:trainers.view');

        Route::resource('students', StudentController::class)->middleware('can:students.view');
        Route::resource('students.bank', StudentBankInformationController::class)->only(['index', 'create', 'store', 'update'])->middleware('can:students.view');

        Route::resource('employees', EmployeeController::class)->middleware('can:employees.view');
        Route::resource('employees.bank', EmployeeBankInformationController::class)->only(['index', 'create', 'store', 'update'])->middleware('can:employees.view');

        // ── Finance ───────────────────────────────────────────────
        Route::resource('assets', AssetController::class)->except(['show'])->middleware('can:assets.view');
        Route::resource('expense-categories', ExpenseCategoryController::class)->middleware('can:expenses.view');
        Route::resource('expenses', ExpenseController::class)->except(['show'])->middleware('can:expenses.view');

        // ── Institute ─────────────────────────────────────────────
        Route::resource('institute', InstituteController::class)->middleware('can:institutes.view');
        Route::resource('institute.bank', InstituteBankInformationController::class)->only(['index', 'create', 'store', 'update'])->middleware('can:institutes.view');
        Route::resource('institute.docs', InstituteLegalDocumentController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('can:institutes.view');

        // ── User Management ───────────────────────────────────────
        Route::resource('users', UserController::class)->middleware('can:users.manage');
        Route::resource('roles', RoleController::class)->middleware('can:roles.manage');

        // ── Website CMS ───────────────────────────────────────────
        Route::prefix('web')->name('web.')->group(function () {
            Route::resource('hero', HeroSliderController::class)->middleware('can:web.hero');
            Route::resource('about', AboutController::class)->middleware('can:web.about');
            Route::resource('courses', WebCourseController::class)->middleware('can:web.courses');
            Route::resource('gallery-categories', GalleryCategoryController::class)->middleware('can:web.gallery');
            Route::resource('gallery', GalleryController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])->middleware('can:web.gallery');
            Route::resource('events', EventController::class)->middleware('can:web.events');
            Route::resource('notice', NoticeController::class)->middleware('can:web.notice');
            Route::resource('social-links', SocialLinkController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('can:web.social-links');
        });

        // ── Forms ─────────────────────────────────────────────────
        Route::prefix('forms')->name('forms.')->group(function () {
            Route::get('admissions/export', [StudentAdmissionFormController::class, 'export'])->name('admissions.export')->middleware('can:forms.admissions');
            Route::resource('admissions', StudentAdmissionFormController::class)->middleware('can:forms.admissions');
            Route::post('admissions/{admission}/approve', [StudentAdmissionFormController::class, 'approve'])->name('admissions.approve')->middleware('can:forms.admissions');
            Route::post('admissions/{admission}/reject', [StudentAdmissionFormController::class, 'reject'])->name('admissions.reject')->middleware('can:forms.admissions');

            Route::get('trainers/export', [TrainerFormController::class, 'export'])->name('trainers.export')->middleware('can:forms.trainers');
            Route::resource('trainers', TrainerFormController::class)->middleware('can:forms.trainers');
            Route::post('trainers/{form}/approve', [TrainerFormController::class, 'approve'])->name('trainers.approve')->middleware('can:forms.trainers');
            Route::post('trainers/{form}/reject', [TrainerFormController::class, 'reject'])->name('trainers.reject')->middleware('can:forms.trainers');

            Route::get('bank/export', [StudentBankInformationFormController::class, 'export'])->name('bank.export')->middleware('can:forms.bank');
            Route::resource('bank', StudentBankInformationFormController::class)->middleware('can:forms.bank');
            Route::post('bank/{form}/approve', [StudentBankInformationFormController::class, 'approve'])->name('bank.approve')->middleware('can:forms.bank');
        });

        // ── Settings ──────────────────────────────────────────────
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index')->middleware('can:settings.manage');
        Route::post('settings', [SettingsController::class, 'update'])->name('settings.update')->middleware('can:settings.manage');
    });

    Route::middleware('permission:trainer')->group(function () {
        Route::get('trainer/dashboard', [TrainerDashboardController::class, 'index'])->name('trainer.dashboard');
    });
});
