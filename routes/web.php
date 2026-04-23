<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner\TenantController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Tenant\BrandController;
use App\Http\Controllers\Tenant\CategoryController;
use App\Http\Controllers\Tenant\CompanySettingsController;
use App\Http\Controllers\Tenant\CustomerController;
use App\Http\Controllers\Tenant\FelConfigController;
use App\Http\Controllers\Tenant\PresentationController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\ProductRestockController;
use App\Http\Controllers\Tenant\SaleController;
use App\Http\Controllers\Tenant\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));
Route::view('/acerca-de', 'marketing.about')->name('marketing.about');
Route::view('/precios', 'marketing.pricing')->name('marketing.pricing');
Route::view('/contactenos', 'marketing.contact')->name('marketing.contact');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::prefix('owner')->name('owner.')->group(function () {
        Route::middleware(['superadmin'])->group(function () {
            Route::resource('tenants', TenantController::class);
            Route::post('tenants/{tenant}/approve', [TenantController::class, 'approve'])->name('tenants.approve');
            Route::post('tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->name('tenants.suspend');
            Route::post('tenants/{tenant}/activate', [TenantController::class, 'activate'])->name('tenants.activate');
            Route::get('tenants/{tenant}/users', [TenantController::class, 'users'])->name('tenants.users');
            Route::get('tenants/{tenant}/users/create', [TenantController::class, 'createUser'])->name('tenants.users.create');
            Route::post('tenants/{tenant}/users', [TenantController::class, 'storeUser'])->name('tenants.users.store');
            Route::get('tenants/{tenant}/users/{user}/edit', [TenantController::class, 'editUser'])->name('tenants.users.edit');
            Route::put('tenants/{tenant}/users/{user}', [TenantController::class, 'updateUser'])->name('tenants.users.update');
            Route::delete('tenants/{tenant}/users/{user}', [TenantController::class, 'deactivateUser'])->name('tenants.users.deactivate');
            Route::post('tenants/{tenant}/users/{user}/restore', [TenantController::class, 'restoreUser'])->name('tenants.users.restore');
            Route::get('tenants/{tenant}/support-login', [TenantController::class, 'supportLogin'])->name('tenants.support-login');
        });

        Route::get('support/return', [SupportController::class, 'returnToAdmin'])->name('support.return');
    });

    Route::middleware(['tenant'])->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('brands', BrandController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('presentations', PresentationController::class)->except(['show']);
        Route::resource('restocks', ProductRestockController::class)->only(['index', 'create', 'store']);
        Route::resource('customers', CustomerController::class);
        Route::resource('suppliers', SupplierController::class)->except(['show']);
        Route::get('sales/print-list', [SaleController::class, 'printIndex'])->name('sales.print-index');
        Route::get('sales/customer-lookup', [SaleController::class, 'lookupCustomerByNit'])->name('sales.customer-lookup');
        Route::get('sales/{sale}/print', [SaleController::class, 'print'])->name('sales.print');
        Route::resource('sales', SaleController::class);
        Route::resource('fel-configs', FelConfigController::class);
        Route::get('company-settings', [CompanySettingsController::class, 'edit'])->name('company-settings.edit');
        Route::put('company-settings', [CompanySettingsController::class, 'update'])->name('company-settings.update');
    });
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
