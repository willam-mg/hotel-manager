<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CashMovementController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ChequeController;
use App\Http\Controllers\CreditCardController;
use App\Http\Controllers\ExchangeFractioningController;
use App\Http\Controllers\ForeignExchangeController;
use App\Http\Controllers\FormRegistrationController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MoneyTransferController;
use App\Http\Controllers\SeizureActController;
use App\Http\Controllers\ServicePaymentController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello world!';
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix' => 'auth'], function () {
    Route::group(['prefix' => 'login'], function() {
        Route::post('/admin', [AuthController::class, 'loginAdmin']);
        Route::post('/cashier', [AuthController::class, 'loginCashier']);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::group(['prefix' => 'admin'], function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::post('/', [AdminController::class, 'store']);
    Route::post('change-password/{id}', [AdminController::class, 'changePassword']);
    Route::get('/{id}', [AdminController::class, 'show']);
    Route::put('/{id}', [AdminController::class, 'update']);
    Route::delete('/{id}', [AdminController::class, 'destroy']);
    Route::delete('/restore/{id}', [AdminController::class, 'restore']);
});

Route::group(['prefix' => 'cash-registers', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/opened/{currency}', [CashRegisterController::class, 'getCashRegisterOpened']);
    Route::get('/', [CashRegisterController::class, 'index']);
    Route::post('/', [CashRegisterController::class, 'store']);
    Route::get('/{id}', [CashRegisterController::class, 'show']);
    Route::put('/{id}', [CashRegisterController::class, 'update']);
    Route::delete('/{id}', [CashRegisterController::class, 'destroy']);
    Route::delete('/restore/{id}', [CashRegisterController::class, 'restore']);
    Route::post('/open', [CashRegisterController::class, 'openCashRegister']);
    Route::post('/add-amount', [CashRegisterController::class, 'addAmountCashRegister']);
    Route::post('/withdraw-amount', [CashRegisterController::class, 'withdrawAmountCashRegister']);
    Route::post('/close', [CashRegisterController::class, 'closeCashRegister']);
    Route::post('/declare', [CashRegisterController::class, 'declare']);
    Route::post('/difference', [CashRegisterController::class, 'difference']);
    Route::post('/cash-count', [CashRegisterController::class, 'cashCount']);
    Route::get('/my/{userId}', [CashRegisterController::class, 'myCashRegisters']);
});

Route::group(['prefix' => 'accounts', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [AccountController::class, 'index']);
    Route::get('/{id}', [AccountController::class, 'show']);
});

Route::group(['prefix' => 'transactions', 'middleware' => 'auth:sanctum'], function () {
    Route::post('deposit', [TransactionController::class, 'deposit']);
    Route::post('plazo-fijo/deposit', [TransactionController::class, 'depositPlazoFijo']);
    Route::post('withdraw', [TransactionController::class, 'withdraw']);
    Route::post('/confirm/{id}', [TransactionController::class, 'confirmTransaction']);
});

Route::group(['prefix' => 'transfers', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/', [TransferController::class, 'store']);
});

Route::group(['prefix' => 'cheques', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/cashed', [ChequeController::class, 'cashed']);
    Route::post('/emited', [ChequeController::class, 'emited']);
    Route::post('/certificate', [ChequeController::class, 'certificate']);
    Route::post('/confirm-payment/{id}', [ChequeController::class, 'confirmPayment']);
    Route::post('/confirm/{id}', [ChequeController::class, 'confirm']);
});

Route::group(['prefix' => 'loans', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/payment', [LoanController::class, 'payment']);
    Route::post('/find-by-number', [LoanController::class, 'getLoanByNumber']);
});

Route::group(['prefix' => 'credit-cards', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/payment', [CreditCardController::class, 'payment']);
    Route::post('/withdraw', [CreditCardController::class, 'withdraw']);
    Route::post('/withdraw/confirm/{id}', [CreditCardController::class, 'withdrawConfirm']);
    Route::post('/find-by-number', [CreditCardController::class, 'getLoanByNumber']);
});

Route::group(['prefix' => 'foreign-exchanges', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/purchase', [ForeignExchangeController::class, 'purchase']);
    Route::post('/sell', [ForeignExchangeController::class, 'sell']);
});

Route::group(['prefix' => 'money-transfers', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/sending', [MoneyTransferController::class, 'sending']);
    Route::post('/payment', [MoneyTransferController::class, 'payment']);
    Route::get('/by-code/{referNumber}', [MoneyTransferController::class, 'getMoneyTransfer']);
});

Route::group(['prefix' => 'services-payment', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/payment', [ServicePaymentController::class, 'payment']);
});

Route::group(['prefix' => 'exchange-fractioning', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/create', [ExchangeFractioningController::class, 'create']);
});

Route::group(['prefix' => 'form-registration', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/create-form-pc001', [FormRegistrationController::class, 'createFormPc001']);
});

Route::group(['prefix' => 'cash-movements', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [CashMovementController::class, 'index']);
    Route::get('/export', [CashMovementController::class, 'exportList']);
    Route::delete('/cancel/{id}', [CashMovementController::class, 'cancel']);
});

Route::group(['prefix' => 'seizure-act', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [SeizureActController::class, 'index']);
    Route::post('/', [SeizureActController::class, 'create']);
});

Route::group(['prefix' => 'cashiers', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [CashierController::class, 'index']);
    Route::get('/{id}', [CashierController::class, 'show']);
    Route::post('/', [CashierController::class, 'store']);
    Route::put('/{id}', [CashierController::class, 'update']);
    Route::put('/change-password/{id}', [CashierController::class, 'changePassword']);
    Route::delete('/{id}', [CashierController::class, 'destroy']);
});

Route::group(['prefix' => 'system-settings', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [SystemSettingController::class, 'index']);
    Route::get('/{id}', [SystemSettingController::class, 'show']);
    Route::put('/current', [SystemSettingController::class, 'showCurrent']);
    Route::put('/{id}', [SystemSettingController::class, 'update']);
});