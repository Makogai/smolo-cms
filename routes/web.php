<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DokumentController;
use App\Http\Controllers\Admin\IsplataController;
use App\Http\Controllers\Admin\KorisnikController;
use App\Http\Controllers\Admin\OdlukaNaknadeController;
use App\Http\Controllers\Admin\PaymentExportController;
use App\Http\Controllers\Admin\PredmetController;
use App\Http\Controllers\Admin\RjesenjeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('korisnici', KorisnikController::class)
        ->parameters(['korisnici' => 'korisnik']);

    Route::resource('predmeti', PredmetController::class)
        ->parameters(['predmeti' => 'predmet']);
    Route::patch('predmeti/{predmet}/status', [PredmetController::class, 'updateStatus'])->name('predmeti.status');

    Route::post('predmeti/{predmet}/dokumenta', [DokumentController::class, 'store'])->name('dokumenta.store');
    Route::post('predmeti/{predmet}/dokumenta/generate-posta', [DokumentController::class, 'generateForPost'])->name('dokumenta.generate-posta');
    Route::get('dokumenta/{dokument}/download', [DokumentController::class, 'download'])->name('dokumenta.download');
    Route::delete('dokumenta/{dokument}', [DokumentController::class, 'destroy'])->name('dokumenta.destroy');

    Route::resource('rjesenja', RjesenjeController::class)
        ->parameters(['rjesenja' => 'rjesenje'])
        ->except(['create', 'edit', 'update']);

    Route::get('isplate/export/pdf', [PaymentExportController::class, 'pdf'])->name('isplate.export.pdf');
    Route::get('isplate/export/txt', [PaymentExportController::class, 'txt'])->name('isplate.export.txt');
    Route::get('isplate/export/excel', [PaymentExportController::class, 'excel'])->name('isplate.export.excel');

    Route::resource('isplate', IsplataController::class)
        ->parameters(['isplate' => 'isplata'])
        ->except(['create', 'edit', 'show', 'update']);

    Route::resource('odluke-naknade', OdlukaNaknadeController::class)
        ->parameters(['odluke-naknade' => 'odluka_naknade'])
        ->only(['index', 'store']);

    Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit.index');
});

require __DIR__.'/settings.php';
