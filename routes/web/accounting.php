<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Presentation\Http\Controllers\Blade\Accounting\ChartOfAccountController;
use App\Presentation\Http\Controllers\Blade\Accounting\GeneralLedgerController;
use App\Presentation\Http\Controllers\Blade\Accounting\TrialBalanceController;
use App\Presentation\Http\Controllers\Blade\Accounting\ClosingEntryController;

Route::prefix('accounting')->name('accounting.')->middleware(['auth'])->group(function () {

    // ChartOfAccount
    Route::get('chart-of-accounts/export/pdf',   [ChartOfAccountController::class, 'exportPdf'])->name('chart-of-accounts.export.pdf');
    Route::get('chart-of-accounts/export/excel', [ChartOfAccountController::class, 'exportExcel'])->name('chart-of-accounts.export.excel');
    Route::get('chart-of-accounts/{chartOfAccount}/pdf',     [ChartOfAccountController::class, 'downloadPdf'])->name('chart-of-accounts.pdf');
    Route::resource('chart-of-accounts', ChartOfAccountController::class);

    // GeneralLedger
    Route::get('general-ledgers/export/pdf',   [GeneralLedgerController::class, 'exportPdf'])->name('general-ledgers.export.pdf');
    Route::get('general-ledgers/export/excel', [GeneralLedgerController::class, 'exportExcel'])->name('general-ledgers.export.excel');
    Route::get('general-ledgers/{generalLedger}/pdf',     [GeneralLedgerController::class, 'downloadPdf'])->name('general-ledgers.pdf');
    Route::resource('general-ledgers', GeneralLedgerController::class);

    // TrialBalance
    Route::get('trial-balances/export/pdf',   [TrialBalanceController::class, 'exportPdf'])->name('trial-balances.export.pdf');
    Route::get('trial-balances/export/excel', [TrialBalanceController::class, 'exportExcel'])->name('trial-balances.export.excel');
    Route::get('trial-balances/{trialBalance}/pdf',     [TrialBalanceController::class, 'downloadPdf'])->name('trial-balances.pdf');
    Route::resource('trial-balances', TrialBalanceController::class);

    // ClosingEntry
    Route::get('closing-entries/export/pdf',   [ClosingEntryController::class, 'exportPdf'])->name('closing-entries.export.pdf');
    Route::get('closing-entries/export/excel', [ClosingEntryController::class, 'exportExcel'])->name('closing-entries.export.excel');
    Route::get('closing-entries/{closingEntry}/pdf',     [ClosingEntryController::class, 'downloadPdf'])->name('closing-entries.pdf');
    Route::resource('closing-entries', ClosingEntryController::class);
});
