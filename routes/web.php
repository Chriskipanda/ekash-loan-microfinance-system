<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\RepaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Language Switcher Route
Route::get('/lang/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'sw'])) {
        session(['locale' => $lang]);
        app()->setLocale($lang);
    }
    return redirect()->back();
})->name('lang.switch');

Route::middleware('auth')->group(function () {
    // BI Dashboard Route
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Member Routes
    Route::resource('members', MemberController::class)->except(['destroy']);
    Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy')->middleware('is.owner');

    // Loan Routes
    Route::resource('loans', LoanController::class)->except(['destroy']);
    Route::delete('loans/{loan}', [LoanController::class, 'destroy'])->name('loans.destroy')->middleware('is.owner');

    // Repayment Routes
    Route::get('/repayments', [RepaymentController::class, 'index'])->name('repayments.index');
    Route::get('/repayments/search/members', [RepaymentController::class, 'searchMembers'])->name('repayments.search.members');
    Route::get('/repayments/member/{member}', [RepaymentController::class, 'memberRepayments'])->name('repayments.member');
    Route::post('/repayments', [RepaymentController::class, 'store'])->name('repayments.store');

    // Report Routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/workstation', [ReportController::class, 'workstationReport'])->name('reports.workstation');
    Route::get('/reports/repayment', [ReportController::class, 'repaymentReport'])->name('reports.repayment');
    Route::get('/reports/loan-disbursal', [ReportController::class, 'loanDisbursalReport'])->name('reports.loan_disbursal');
});

require __DIR__.'/auth.php';
