<?php

use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\ChartOfAccountController;
use App\Http\Controllers\API\V1\ContactController;
use App\Http\Controllers\API\V1\CountryController;
use App\Http\Controllers\API\V1\Dashboard\Purchase\OrderController as DashboardPurchaseOrderController;
use App\Http\Controllers\API\V1\DistrictController;
use App\Http\Controllers\API\V1\InventoryController;
use App\Http\Controllers\API\V1\ItemController;
use App\Http\Controllers\API\V1\ProvinceController;
use App\Http\Controllers\API\V1\Purchase\InvoiceController;
use App\Http\Controllers\API\V1\Purchase\OrderController;
use App\Http\Controllers\API\V1\Purchase\OrderItemController;
use App\Http\Controllers\API\V1\Purchase\PaymentController;
use App\Http\Controllers\API\V1\Purchase\ReceiveController;
use App\Http\Controllers\API\V1\RegencyController;
use App\Http\Controllers\API\V1\Sales\OrderController as SalesOrderController;
use App\Http\Controllers\API\V1\SupplierController;
use App\Http\Controllers\API\V1\UserController;
use App\Http\Controllers\API\V1\VillageController;
use App\Http\Controllers\PurchasePaymentController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->namespace('API/V1')->group(function () {
    Route::middleware('api')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('login', [AuthController::class, 'login'])->withoutMiddleware([JwtMiddleware::class]);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('me', [AuthController::class, 'me']);
        });
        Route::prefix('dashboard')->group(function () {
            Route::prefix('purchase')->group(function () {
                Route::prefix('order')->group(function () {
                    Route::get('summary', [DashboardPurchaseOrderController::class, 'summary']);
                });
            });
        });
        Route::prefix('inventories')->group(function () {
            Route::get('/', [InventoryController::class, 'index'])->name('inventory');
        });
        Route::prefix('sales')->group(function () {
            Route::prefix('orders')->group(function () {
                Route::get('/', [SalesOrderController::class, 'index'])->name('sales.order');
                Route::post('/', [SalesOrderController::class, 'store'])->name('sales.order.create');
                Route::get('/{id}', [SalesOrderController::class, 'show'])->name('sales.order.view')->where('id', '[0-9]+');
                Route::put('/{id}', [SalesOrderController::class, 'update'])->name('sales.order.update')->where('id', '[0-9]+');
                Route::delete('/{id}', [SalesOrderController::class, 'destroy'])->name('sales.order.delete')->where('id', '[0-9]+');
                Route::prefix('/{id}/items')->group(function () {
                    Route::post('/', [OrderItemController::class, 'store'])->name('sales.order.item.create');
                });
            });
        });
        Route::prefix('purchase')->group(function () {
            Route::prefix('orders')->group(function () {
                Route::get('/', [OrderController::class, 'index'])->name('purchase.order');
                Route::post('/', [OrderController::class, 'store'])->name('purchase.order.create');
                Route::get('/{id}', [OrderController::class, 'show'])->name('purchase.order.view')->where('id', '[0-9]+');
                Route::put('/{id}', [OrderController::class, 'update'])->name('purchase.order.update')->where('id', '[0-9]+');
                Route::delete('/{id}', [OrderController::class, 'destroy'])->name('purchase.order.delete')->where('id', '[0-9]+');
                Route::prefix('/{id}/items')->group(function () {
                    Route::post('/', [OrderItemController::class, 'store'])->name('purchase.order.item.create');
                });
            });
            Route::prefix('receives')->group(function () {
                Route::get('/', [ReceiveController::class, 'index'])->name('purchase.receive');
                Route::post('/', [ReceiveController::class, 'store'])->name('purchase.receive.create');
                Route::get('/{id}', [ReceiveController::class, 'show'])->name('purchase.receive.view');
                Route::put('/{id}', [ReceiveController::class, 'update'])->name('purchase.receive.update');
                Route::delete('/{id}', [ReceiveController::class, 'destroy'])->name('purchase.receive.delete');
            });
            Route::prefix('invoices')->group(function () {
                Route::get('/', [InvoiceController::class, 'index'])->name('purchase.invoice');
                Route::post('/', [InvoiceController::class, 'store'])->name('purchase.invoice.create');
                Route::get('/{id}', [InvoiceController::class, 'show'])->name('purchase.invoice.view');
                Route::put('/{id}', [InvoiceController::class, 'update'])->name('purchase.invoice.update');
                Route::delete('/{id}', [InvoiceController::class, 'destroy'])->name('purchase.invoice.delete');
            });
            Route::prefix('payments')->group(function () {
                Route::get('/', [PaymentController::class, 'index'])->name('purchase.invoice');
                Route::post('/', [PaymentController::class, 'store'])->name('purchase.invoice.create');
                Route::get('/{id}', [PaymentController::class, 'show'])->name('purchase.invoice.view');
                Route::put('/{id}', [PaymentController::class, 'update'])->name('purchase.invoice.update');
                Route::delete('/{id}', [PaymentController::class, 'destroy'])->name('purchase.invoice.delete');
            });
        });
        Route::prefix('master')->group(function () {
            Route::prefix('chart-of-accounts')->group(function () {
                Route::get('/', [ChartOfAccountController::class, 'index'])->name('master.chart-of-account');
            });
            Route::prefix('contacts')->group(function () {
                Route::get('/', [ContactController::class, 'index'])->name('master.contact');
                Route::post('/', [ContactController::class, 'store'])->name('master.contact.create');
                Route::get('/{id}', [ContactController::class, 'show'])->name('master.contact.view');
                Route::put('/{id}', [ContactController::class, 'update'])->name('master.contact.update');
                Route::delete('/{id}', [ContactController::class, 'destroy'])->name('master.contact.delete');
            });
            Route::prefix('suppliers')->group(function () {
                Route::get('/', [SupplierController::class, 'index'])->name('master.supplier');
            });
            Route::prefix('items')->group(function () {
                Route::get('/', [ItemController::class, 'index'])->name('master.item');
                Route::post('/', [ItemController::class, 'store'])->name('master.item.create');
                Route::put('/{id}', [ItemController::class, 'update'])->name('master.item.update');
                Route::delete('/{id}', [ItemController::class, 'destroy'])->name('master.item.delete');
            });
        });
    });

    /**
     * Public API
     */
    Route::prefix('master')->group(function () {
        Route::get('countries', [CountryController::class, 'index'])
            ->name('master.country');
        Route::get('countries/{country}/provinces', [ProvinceController::class, 'indexByCountry']
            )->name('master.country.province');
        Route::get('countries/{country}/provinces/{province}/regencies', [RegencyController::class, 'indexByProvince'])
            ->name('master.country.province.regency');
        Route::get('countries/{country}/provinces/{province}/regencies/{regency}/districts', [DistrictController::class, 'indexByRegency'])
            ->name('master.country.province.regency.district');
        Route::get('countries/{country}/provinces/{province}/regencies/{regency}/districts/{district}/villages', [VillageController::class, 'indexByDistrict'])
            ->name('master.country.province.regency.district.village');
    });
});

