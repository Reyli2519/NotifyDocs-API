<?php

use App\Http\Controllers\Apps\ReceiptApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReceiptApiController::class, 'index'])->name('apps.receipts.index');
Route::post('/comprobantes', [ReceiptApiController::class, 'storeWeb'])->middleware('throttle:30,1')->name('apps.receipts.store');
Route::delete('/comprobantes/{digitalReceipt}', [ReceiptApiController::class, 'destroy'])->middleware('throttle:30,1')->name('apps.receipts.destroy');

Route::prefix('api/v1/comprobantes')->name('api.receipts.')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [ReceiptApiController::class, 'apiIndex'])->name('index');
    Route::post('/', [ReceiptApiController::class, 'apiStore'])->name('store');
    Route::get('/{receiptNumber}', [ReceiptApiController::class, 'apiShow'])->name('show');
});
