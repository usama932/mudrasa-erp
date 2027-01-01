<?php

use Illuminate\Support\Facades\Route;
use Modules\SchoolManagement\Http\Controllers\AccountController;
use Modules\SchoolManagement\Http\Controllers\AccountReportController;
use Modules\SchoolManagement\Http\Controllers\AdmissionApplicationController;
use Modules\SchoolManagement\Http\Controllers\AttendanceController;
use Modules\SchoolManagement\Http\Controllers\CampusController;
use Modules\SchoolManagement\Http\Controllers\DashboardController;
use Modules\SchoolManagement\Http\Controllers\DepartmentController;
use Modules\SchoolManagement\Http\Controllers\ExamController;
use Modules\SchoolManagement\Http\Controllers\FeeController;
use Modules\SchoolManagement\Http\Controllers\FeeReportController;
use Modules\SchoolManagement\Http\Controllers\FeeSheetController;
use Modules\SchoolManagement\Http\Controllers\HifzController;
use Modules\SchoolManagement\Http\Controllers\HifzExamController;
use Modules\SchoolManagement\Http\Controllers\HifzExamPaperController;
use Modules\SchoolManagement\Http\Controllers\HifzExamSetupController;
use Modules\SchoolManagement\Http\Controllers\HifzExamSheetController;
use Modules\SchoolManagement\Http\Controllers\SalaryController;
use Modules\SchoolManagement\Http\Controllers\SchoolClassController;
use Modules\SchoolManagement\Http\Controllers\SchoolStaffController;
use Modules\SchoolManagement\Http\Controllers\SectionController;
use Modules\SchoolManagement\Http\Controllers\StudentController;
use Modules\SchoolManagement\Http\Controllers\SubjectController;
use Modules\SchoolManagement\Http\Controllers\TeacherController;
use Modules\SchoolManagement\Http\Controllers\VoucherController;
use Modules\SchoolManagement\Http\Controllers\Website\AdmissionController;
use Modules\SchoolManagement\Http\Controllers\Website\MediaController;
use Modules\SchoolManagement\Http\Controllers\Website\PageController;
use Modules\SchoolManagement\Http\Controllers\WebsiteAdminController;

Route::middleware(['auth', 'verified'])
    ->prefix('admin/school')
    ->as('school.')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('school.dashboard'));
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        // Ajax data endpoints (must be before resource routes)
        Route::get('campuses/data', [CampusController::class,      'data'])->name('campuses.data');
        Route::get('departments/data', [DepartmentController::class,   'data'])->name('departments.data');
        Route::get('classes/data', [SchoolClassController::class,  'data'])->name('classes.data');
        Route::get('sections/data', [SectionController::class,      'data'])->name('sections.data');
        Route::get('teachers/data', [TeacherController::class,      'data'])->name('teachers.data');
        Route::get('students/data', [StudentController::class,      'data'])->name('students.data');
        Route::patch('students/{student}/para-quantity', [StudentController::class, 'updateParaQuantity'])->name('students.para-quantity.update');
        Route::patch('students/{student}/status', [StudentController::class, 'updateStatus'])->name('students.status.update');
        Route::get('students/{student}/photo', [StudentController::class, 'photo'])->name('students.photo');
        Route::get('students/former', [StudentController::class, 'former'])->name('students.former');
        Route::patch('students/{student}/leave', [StudentController::class, 'recordLeaving'])->name('students.leave');
        Route::patch('students/{student}/readmit', [StudentController::class, 'readmit'])->name('students.readmit');

        Route::resource('campuses', CampusController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('classes', SchoolClassController::class);
        Route::resource('sections', SectionController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('students', StudentController::class);
        Route::resource('staff', SchoolStaffController::class)->except(['show']);

        // Fees Management
        Route::prefix('fees')->name('fees.')->group(function () {
            Route::get('/', [FeeController::class, 'index'])->name('index');
            Route::get('/collect', [FeeController::class, 'create'])->name('create');
            Route::post('/collect', [FeeController::class, 'store'])->name('store');
            Route::get('/student-list', [FeeSheetController::class, 'index'])->name('sheet');
            Route::put('/student-list', [FeeSheetController::class, 'update'])->name('sheet.update');
            Route::get('/search-student', [FeeController::class, 'searchStudent'])->name('search-student');
            Route::get('/students/{student}/dues', [FeeController::class, 'dues'])->name('dues');
            Route::get('/receipts/{receipt}', [FeeController::class, 'receipt'])->name('receipt');
            Route::post('/receipts/{receipt}/cancel', [FeeController::class, 'cancel'])->name('cancel');

            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/', [FeeReportController::class, 'index'])->name('index');
                Route::get('/department', [FeeReportController::class, 'departmentSummary'])->name('department');
                Route::get('/class', [FeeReportController::class, 'classSummary'])->name('class');
            });

            Route::get('/{feePayment}', [FeeController::class, 'show'])->name('show');
        });

        // Attendance
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

        // Hifz & Nazra
        Route::get('hifz', [HifzController::class, 'index'])->name('hifz.index');
        Route::post('hifz', [HifzController::class, 'store'])->name('hifz.store');
        Route::get('hifz/students/{student}', [HifzController::class, 'student'])->name('hifz.student');

        // Exams & results
        Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::get('exams', [ExamController::class, 'index'])->name('exams.index');
        Route::post('exams', [ExamController::class, 'store'])->name('exams.store');
        Route::put('exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');
        Route::get('exams/{exam}/marks', [ExamController::class, 'marks'])->name('exams.marks');
        Route::post('exams/{exam}/marks', [ExamController::class, 'saveMarks'])->name('exams.marks.save');
        Route::get('exams/{exam}/results', [ExamController::class, 'results'])->name('exams.results');
        Route::get('exams/{exam}/card', [ExamController::class, 'card'])->name('exams.card');

        // Hifz exams (para categories, questions per subject)
        Route::prefix('hifz-exams')->name('hifz-exams.')->group(function () {
            Route::get('setup', [HifzExamSetupController::class, 'edit'])->name('setup');
            Route::put('setup', [HifzExamSetupController::class, 'update'])->name('setup.update');
            Route::get('/', [HifzExamController::class, 'index'])->name('index');
            Route::post('/', [HifzExamController::class, 'store'])->name('store');
            Route::put('{exam}', [HifzExamController::class, 'update'])->whereNumber('exam')->name('update');
            Route::delete('{exam}', [HifzExamController::class, 'destroy'])->whereNumber('exam')->name('destroy');
            Route::get('{exam}/marks', [HifzExamController::class, 'marks'])->name('marks');
            Route::patch('{exam}/students/{student}', [HifzExamController::class, 'saveRow'])->name('rows.save');
            Route::post('{exam}/autofill', [HifzExamController::class, 'autofill'])->name('autofill');
            Route::post('{exam}/apply-setup', [HifzExamController::class, 'applySetup'])->name('apply-setup');
            Route::get('{exam}/paper', [HifzExamPaperController::class, 'edit'])->name('paper');
            Route::put('{exam}/paper', [HifzExamPaperController::class, 'update'])->name('paper.update');
            Route::get('{exam}/sheets/{type}', [HifzExamSheetController::class, 'show'])->whereIn('type', ['exam', 'entry', 'class', 'seating', 'overview', 'remarks', 'labels'])->name('sheets');
            Route::get('{exam}/results', [HifzExamController::class, 'results'])->name('results');
            Route::get('{exam}/print', [HifzExamController::class, 'print'])->name('print');
            Route::get('{exam}/cards', [HifzExamController::class, 'cards'])->name('cards');
            Route::get('{exam}/students/{student}/card', [HifzExamController::class, 'card'])->name('card');
        });

        // Accounts (double-entry)
        Route::prefix('accounts')->name('accounts.')->group(function () {
            Route::get('/', [VoucherController::class, 'index'])->name('vouchers.index');
            Route::get('vouchers/create', [VoucherController::class, 'create'])->name('vouchers.create');
            Route::post('vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
            Route::get('vouchers/{voucher}', [VoucherController::class, 'show'])->name('vouchers.show');
            Route::post('vouchers/{voucher}/cancel', [VoucherController::class, 'cancel'])->name('vouchers.cancel');

            Route::get('chart', [AccountController::class, 'index'])->name('chart');
            Route::post('chart', [AccountController::class, 'store'])->name('chart.store');
            Route::put('chart/{account}', [AccountController::class, 'update'])->name('chart.update');
            Route::post('funds', [AccountController::class, 'storeFund'])->name('funds.store');
            Route::put('funds/{fund}', [AccountController::class, 'updateFund'])->name('funds.update');

            Route::get('reports/ledger', [AccountReportController::class, 'ledger'])->name('reports.ledger');
            Route::get('reports/trial-balance', [AccountReportController::class, 'trialBalance'])->name('reports.trial-balance');
            Route::get('reports/income-expenditure', [AccountReportController::class, 'incomeExpenditure'])->name('reports.income-expenditure');
            Route::get('reports/balance-sheet', [AccountReportController::class, 'balanceSheet'])->name('reports.balance-sheet');
            Route::get('reports/funds', [AccountReportController::class, 'funds'])->name('reports.funds');
        });

        // Public website and admission requests
        Route::prefix('website')->name('website.')->group(function () {
            Route::get('settings', [WebsiteAdminController::class, 'settings'])->name('settings');
            Route::put('settings', [WebsiteAdminController::class, 'updateSettings'])->name('settings.update');
            Route::get('posts', [WebsiteAdminController::class, 'posts'])->name('posts.index');
            Route::get('posts/create', [WebsiteAdminController::class, 'createPost'])->name('posts.create');
            Route::post('posts', [WebsiteAdminController::class, 'storePost'])->name('posts.store');
            Route::get('posts/{post}/edit', [WebsiteAdminController::class, 'editPost'])->name('posts.edit');
            Route::put('posts/{post}', [WebsiteAdminController::class, 'updatePost'])->name('posts.update');
            Route::delete('posts/{post}', [WebsiteAdminController::class, 'destroyPost'])->name('posts.destroy');
            Route::get('photos', [WebsiteAdminController::class, 'photos'])->name('photos.index');
            Route::post('photos', [WebsiteAdminController::class, 'storePhotos'])->name('photos.store');
            Route::delete('photos/{photo}', [WebsiteAdminController::class, 'destroyPhoto'])->name('photos.destroy');
        });
        Route::get('admissions', [AdmissionApplicationController::class, 'index'])->name('admissions.index');
        Route::get('admissions/{application}', [AdmissionApplicationController::class, 'show'])->name('admissions.show');
        Route::patch('admissions/{application}', [AdmissionApplicationController::class, 'update'])->name('admissions.update');

        // Salaries
        Route::get('salaries', [SalaryController::class, 'index'])->name('salaries.index');
        Route::get('salaries/history', [SalaryController::class, 'history'])->name('salaries.history');
        Route::post('salaries/teachers/{teacher}/pay', [SalaryController::class, 'pay'])->name('salaries.pay');
        Route::get('salaries/{payment}/slip', [SalaryController::class, 'slip'])->name('salaries.slip');
        Route::delete('salaries/{payment}', [SalaryController::class, 'destroy'])->name('salaries.destroy');
    });

// Public madrasa website (no login).
Route::name('website.')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('about', [PageController::class, 'about'])->name('about');
    Route::get('programs', [PageController::class, 'programs'])->name('programs');
    Route::get('programs/{program}', [PageController::class, 'program'])->where('program', '[a-z\-]+')->name('program');
    Route::get('campuses', [PageController::class, 'campuses'])->name('campuses');
    Route::get('gallery', [PageController::class, 'gallery'])->name('gallery');
    Route::get('news', [PageController::class, 'news'])->name('news');
    Route::get('news/{post}', [PageController::class, 'post'])->whereNumber('post')->name('post');
    Route::get('contact', [PageController::class, 'contact'])->name('contact');
    Route::get('rules', [PageController::class, 'rules'])->name('rules');
    Route::get('admission', [AdmissionController::class, 'create'])->name('admission');
    Route::post('admission', [AdmissionController::class, 'store'])->middleware('throttle:5,10')->name('admission.store');
    Route::get('website-media/{type}/{id}', MediaController::class)->whereIn('type', ['photos', 'posts'])->whereNumber('id')->name('media');
    Route::get('sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
});
