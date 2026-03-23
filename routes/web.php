<?php

use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('invoices', InvoiceController::class)->except(['destroy', 'edit', 'create', 'store']);
Route::post('invoices/ajax', [InvoiceController::class, 'getInvoices'])->name('invoices.getInvoices');
Route::get('invoices/{id}/download', [InvoiceController::class, 'download'])->name('invoices.download');
