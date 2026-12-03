<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\UnitController;
use App\Http\Controllers\Owner\StockMovementController;
use App\Http\Controllers\Owner\ShopProductController;
use App\Http\Controllers\Owner\ShopPurchaseController;
use App\Http\Controllers\Owner\SaleController;
use App\Http\Controllers\Backend\SupplierController;
use App\Http\Controllers\Owner\CustomerController;
use App\Http\Controllers\Owner\CustomerDueController;
use App\Http\Controllers\Owner\SupplierPaymentController;
use App\Http\Controllers\Owner\ExpenseCategoryController;
use App\Http\Controllers\Owner\ExpenseController;
use App\Http\Controllers\Owner\OtherIncomeController;
use App\Http\Controllers\Owner\IncomeExpenseController;
use App\Http\Controllers\Owner\SettingsController;



Route::get('/', function () {
    return view('portal');
})->name('portal.home');

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');



Route::get('/categories', [CategoryController::class, 'index'])
    ->name('owner.categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('owner.categories.store');

Route::put('/categories/{category}', [CategoryController::class, 'update'])
    ->name('owner.categories.update');

Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
    ->name('owner.categories.destroy');


Route::get('/units', [UnitController::class, 'index'])
    ->name('owner.units.index');

Route::post('/units', [UnitController::class, 'store'])
    ->name('owner.units.store');

Route::put('/units/{unit}', [UnitController::class, 'update'])
    ->name('owner.units.update');

Route::delete('/units/{unit}', [UnitController::class, 'destroy'])
    ->name('owner.units.destroy');

// ======================// Stock Movement
Route::get('/stock-movements', [StockMovementController::class, 'index'])
    ->name('owner.stock-movements.index');

Route::post('/stock-movements/adjustment', [StockMovementController::class, 'storeAdjustment'])
    ->name('owner.stock-movements.adjustment');
// ======================
// Global Product Catalog
Route::get('/product-catalog', [ShopProductController::class, 'catalog'])
    ->name('owner.shop-products.catalog');

Route::post('/product-catalog/claim', [ShopProductController::class, 'claim'])
    ->name('owner.shop-products.claim');

// Shop Products
Route::get('/shop-products', [ShopProductController::class, 'index'])
    ->name('owner.shop-products.index');

Route::get('/shop-products/{shopProduct}', [ShopProductController::class, 'show'])
    ->name('owner.shop-products.show');

Route::delete('/shop-products/{shopProduct}', [ShopProductController::class, 'destroy'])
    ->name('owner.shop-products.destroy');

// Purchase
Route::get('/shop-products/{shopProduct}/purchase', [ShopPurchaseController::class, 'create'])
    ->name('owner.shop-products.purchase');

Route::post('/shop-products/{shopProduct}/purchase', [ShopPurchaseController::class, 'store'])
    ->name('owner.shop-products.purchase.store');

// ======================


// ======================


// ======================


// ======================


// ======================


// ======================


// ======================


// ======================






});



Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('suppliers', SupplierController::class)
            ->except(['show']);

    });

    Route::middleware('auth')->prefix('owner')->name('owner.')->group(function () {

        Route::prefix('sales')->name('sales.')->controller(SaleController::class)->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');

            Route::get('/', 'index')->name('index');

            Route::get('/{sale}/invoice', 'invoice')->name('invoice');
            Route::get('/{sale}', 'show')->name('show');
        });


Route::prefix('income-expense')
    ->name('income-expense.')
    ->controller(IncomeExpenseController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/income', 'income')->name('income');

        Route::get('/expense', 'expense')->name('expense');

        Route::get('/report', 'report')->name('report');
    });

    Route::prefix('other-incomes')
        ->name('other-incomes.')
        ->controller(OtherIncomeController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');

            Route::get('/{otherIncome}/edit', 'edit')->name('edit');
            Route::put('/{otherIncome}', 'update')->name('update');
            Route::get('/{otherIncome}', 'show')->name('show');
            Route::delete('/{otherIncome}', 'destroy')->name('destroy');
        });



        Route::prefix('purchases')
            ->name('purchases.')
            ->controller(ShopPurchaseController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/{purchase}', 'show')->name('show');
            });

        Route::prefix('customers')
            ->name('customers.')
            ->controller(CustomerController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/{customer}/edit', 'edit')->name('edit');

                Route::put('/{customer}', 'update')->name('update');

                Route::patch('/{customer}/status', 'toggleStatus')->name('status');

                Route::delete('/{customer}', 'destroy')->name('destroy');
            });



    Route::prefix('customer-due')
        ->name('customer-due.')
        ->controller(\App\Http\Controllers\Owner\CustomerDueController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/{customer}/collect', 'create')
                ->name('create');

            Route::post('/{customer}/collect', 'store')
                ->name('store');

            Route::get('/receipt/{collection}', 'receipt')
                ->name('receipt');
        });


    Route::prefix('supplier-payments')
        ->name('supplier-payments.')
        ->controller(SupplierPaymentController::class)
        ->group(function () {

            // Supplier Due List
            Route::get('/', 'index')->name('index');
            Route::get('/ledger', 'ledgerIndex')->name('ledger-index');
            Route::get('/ledger/{supplier}', 'ledger')->name('ledger');
            // Supplier Payment
            Route::get('/{supplier}/create', 'create')->name('create');
            Route::post('/{supplier}', 'store')->name('store');

            // Payment History
            Route::get('/history', 'history')->name('history');

            // Supplier Ledger 

            // Payment Receipt
            Route::get('/{payment}/receipt', 'receipt')->name('receipt');
        });



Route::prefix('expenses')->name('expenses.')->group(function () {

    // Expense Categories
    Route::prefix('categories')
        ->name('categories.')
        ->controller(ExpenseCategoryController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');

            Route::get('/{category}/edit', 'edit')->name('edit');
            Route::put('/{category}', 'update')->name('update');
            Route::delete('/{category}', 'destroy')->name('destroy');
        });

    // Expenses
    Route::controller(ExpenseController::class)->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
 

        Route::get('/{expense}/edit', 'edit')->name('edit');
        Route::put('/{expense}', 'update')->name('update');

        Route::get('/{expense}', 'show')->name('show');
        Route::delete('/{expense}', 'destroy')->name('destroy');
    });





  




});

        Route::prefix('settings')
            ->name('settings.')
            ->controller(SettingsController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::put('/', 'update')->name('update');

            });



});



