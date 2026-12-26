
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\ShopController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerCheckoutController;
use App\Http\Controllers\Customer\RazorpayPaymentController;
use App\Http\Controllers\Customer\CustomCakeOrderController as CustomerCustomCakeOrderController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RawMaterialController;
use App\Http\Controllers\Admin\FinishedGoodsController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\POSController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\AdminAuthController;



use App\Http\Controllers\Admin\StockLedgerController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\SupplierPurchaseController;
use App\Http\Controllers\Admin\CustomCakeOrderController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeePaymentController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DeliveryAreaController;
use App\Http\Controllers\Admin\WastageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\TwoFactorController;
use App\Http\Controllers\Admin\AdminNotificationController;
// ==========================================
// ADMIN / STAFF AUTHENTICATION
// ==========================================

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// FIRST-TIME TWO-FACTOR SETUP
Route::get('/admin/two-factor/setup', [TwoFactorController::class, 'showSetup'])
    ->middleware(['auth:web', 'require.admin.2fa'])
    ->name('admin.two-factor.setup.show');

// GOOGLE AUTHENTICATOR LOGIN CHALLENGE
Route::get('/admin/two-factor/challenge', [AdminAuthController::class, 'showTwoFactorChallenge'])
    ->name('admin.two-factor.challenge');

Route::post('/admin/two-factor/challenge', [AdminAuthController::class, 'verifyTwoFactorChallenge'])
    ->name('admin.two-factor.verify');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware('auth:web')
    ->name('admin.logout');


// ==========================================
// SUPER ADMIN
// ==========================================

Route::get('/super-admin/login', [AdminAuthController::class, 'showSuperAdminLogin'])
    ->name('super-admin.login');

Route::post('/super-admin/login', [AdminAuthController::class, 'superAdminLogin'])
    ->name('super-admin.login.submit');
Route::get('/super-admin/dashboard', function () {
    if (auth('web')->user()?->role?->role_code !== 'super_admin') {
        abort(403, 'Only Super Admin can access this page.');
    }

    return view('super-admin.dashboard');
})->middleware(['auth:web', 'require.admin.2fa'])->name('super-admin.dashboard');

Route::get('/super-admin/branches/dashboard', [
    \App\Http\Controllers\SuperAdmin\BranchDashboardController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.dashboard');
Route::get('/super-admin/branches/performance', [
    \App\Http\Controllers\SuperAdmin\BranchPerformanceController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.performance');

Route::get('/super-admin/branches', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.index');


Route::get('/super-admin/users', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.index');

Route::get('/super-admin/users/create', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'create'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.create');

Route::post('/super-admin/users', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'store'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.store');
Route::get('/super-admin/users/{id}', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'show'
])->whereNumber('id')->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.show');

Route::get('/super-admin/users/{id}/edit', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'edit'
])->whereNumber('id')->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.edit');

Route::put('/super-admin/users/{id}', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'update'
])->whereNumber('id')->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.update');

Route::delete('/super-admin/users/{id}', [
    \App\Http\Controllers\SuperAdmin\UserController::class,
    'destroy'
])->whereNumber('id')->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.users.destroy');


// ==========================================
// ==========================================
// SUPER ADMIN - WEBSITE USERS
// ==========================================

Route::get('/super-admin/website-users', [
    \App\Http\Controllers\SuperAdmin\WebsiteUserController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-users.index');

Route::get('/super-admin/website-users/{branch}', [
    \App\Http\Controllers\SuperAdmin\WebsiteUserController::class,
    'branchUsers'
])->whereNumber('branch')->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-users.branch');

Route::get('/super-admin/website-users/{branch}/customers/{customer}', [
    \App\Http\Controllers\SuperAdmin\WebsiteUserController::class,
    'show'
])->whereNumber('branch')->whereNumber('customer')
  ->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-users.show');
// SUPER ADMIN - WEBSITE PROFILE
// ==========================================

Route::get('/super-admin/website-profile', [
    \App\Http\Controllers\SuperAdmin\WebsiteProfileController::class,
    'index'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-profile.index');

Route::put('/super-admin/website-profile', [
    \App\Http\Controllers\SuperAdmin\WebsiteProfileController::class,
    'update'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-profile.update');

Route::post('/super-admin/website-profile/logo', [
    \App\Http\Controllers\SuperAdmin\WebsiteProfileController::class,
    'uploadLogo'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-profile.logo.upload');

Route::delete('/super-admin/website-profile/logo', [
    \App\Http\Controllers\SuperAdmin\WebsiteProfileController::class,
    'removeLogo'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.website-profile.logo.remove');
// ==========================================
// BRANCH ADMIN
// ==========================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth:web', 'require.admin.2fa'])
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ADMIN NOTIFICATIONS
        Route::prefix('notifications')->name('notifications.')->controller(AdminNotificationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/dropdown', 'dropdown')->name('dropdown');
            Route::get('/unread-count', 'unreadCount')->name('unread-count');
            Route::post('/{notification}/read', 'markRead')->whereNumber('notification')->name('read');
            Route::post('/mark-all-read', 'markAllRead')->name('mark-all-read');
            Route::delete('/{notification}', 'destroy')->whereNumber('notification')->name('destroy');
        });

        // ADMIN SETTINGS
        Route::get('/settings', [SettingsController::class, 'index'])
            ->name('settings.index');

        Route::get('/settings/company-branch', [SettingsController::class, 'companyBranch'])
            ->name('settings.company-branch');


        Route::put('/settings/branch/{branch}', [SettingsController::class, 'updateBranch'])
            ->name('settings.branch.update');

        Route::get('/settings/security-access', [SettingsController::class, 'securityAccess'])
            ->name('settings.security-access');

        // GOOGLE AUTHENTICATOR MANAGEMENT
        Route::post('/settings/security-access/two-factor/setup', [TwoFactorController::class, 'setup'])
            ->name('two-factor.setup');

        Route::post('/settings/security-access/two-factor/confirm', [TwoFactorController::class, 'confirmSetup'])
            ->name('two-factor.confirm');

        Route::post('/settings/security-access/two-factor/disable', [TwoFactorController::class, 'disable'])
            ->name('two-factor.disable');

        Route::get('/settings/backup-recovery/branch/{filename}/preview', [BackupController::class, 'previewBranchRestore'])
            ->where('filename', 'branch_[0-9]+_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.json\.gz')
            ->name('settings.backup-recovery.branch.preview');

        Route::post('/settings/backup-recovery/branch/{filename}/restore', [BackupController::class, 'restoreBranchBackup'])
            ->where('filename', 'branch_[0-9]+_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.json\.gz')
            ->name('settings.backup-recovery.branch.restore');

        Route::post('/settings/backup-recovery/branch/{filename}/validate', [BackupController::class, 'validateExistingBranchBackup'])
    ->where('filename', 'branch_[0-9]+_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.json\.gz')
    ->name('settings.backup-recovery.branch.existing.validate');
Route::post('/settings/backup-recovery/branch/validate', [BackupController::class, 'validateBranchUpload'])
    ->name('settings.backup-recovery.branch.validate');
Route::post('/settings/backup-recovery/branch', [BackupController::class, 'createBranch'])
    ->name('settings.backup-recovery.branch.create');

Route::get('/settings/backup-recovery/branch/{filename}/download', [BackupController::class, 'downloadBranch'])
    ->where('filename', 'branch_[0-9]+_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.json\.gz')
    ->name('settings.backup-recovery.branch.download');

Route::delete('/settings/backup-recovery/branch/{filename}', [BackupController::class, 'destroyBranch'])
    ->where('filename', 'branch_[0-9]+_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.json\.gz')
    ->name('settings.backup-recovery.branch.destroy');
Route::get('/settings/backup-recovery', [BackupController::class, 'index'])
    ->name('settings.backup-recovery');

Route::post('/settings/backup-recovery', [BackupController::class, 'create'])
    ->name('settings.backup-recovery.create');

Route::get('/settings/backup-recovery/{filename}/download', [BackupController::class, 'download'])
    ->where('filename', 'database_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.sql\.gz')
    ->name('settings.backup-recovery.download');

Route::delete('/settings/backup-recovery/{filename}', [BackupController::class, 'destroy'])
    ->where('filename', 'database_[0-9]{8}_[0-9]{6}_[a-z0-9]{6}\.sql\.gz')
    ->name('settings.backup-recovery.destroy');

        Route::get('/settings/activity-logs', [SettingsController::class, 'activityLogs'])
            ->name('settings.activity-logs');

        Route::get('/settings/activity-logs/{id}', [SettingsController::class, 'showActivity'])->whereNumber('id')->name('settings.activity-logs.show');

        // STOCK MANAGEMENT - READ ONLY OVERVIEW
        Route::get('/stock', [StockController::class, 'index'])
            ->name('stock.index');
// STOCK LEDGER
Route::get('/stock-ledger', [StockLedgerController::class, 'index'])
    ->name('stock.ledger');


        // ==========================================
        // CATEGORY MANAGEMENT
        // ==========================================

        Route::resource('categories', CategoryController::class);


        // ==========================================
        // PRODUCT MANAGEMENT
        // ==========================================

        Route::resource('products', ProductController::class);


// FINISHED GOODS STOCK
Route::get('/finished-goods', [FinishedGoodsController::class, 'index'])
    ->name('stock.finished-goods');

Route::post('/finished-goods/save-stock', [FinishedGoodsController::class, 'saveStock'])
    ->name('stock.finished-goods.save');

// RAW MATERIAL MANAGEMENT// RAW MATERIAL MANAGEMENT
Route::get('/raw-materials', [RawMaterialController::class, 'index'])
    ->name('stock.raw-materials');

Route::get('/raw-materials/create', [RawMaterialController::class, 'create'])
    ->name('stock.raw-materials.create');

Route::post('/raw-materials', [RawMaterialController::class, 'store'])
    ->name('stock.raw-materials.store');

Route::get('/raw-materials/{id}', [RawMaterialController::class, 'show'])
    ->name('stock.raw-materials.show');

Route::get('/raw-materials/{id}/edit', [RawMaterialController::class, 'edit'])
    ->name('stock.raw-materials.edit');

Route::put('/raw-materials/{id}', [RawMaterialController::class, 'update'])
    ->name('stock.raw-materials.update');


        // ==========================================
        // WASTAGE MANAGEMENT
Route::get('/wastage', [WastageController::class, 'index'])
    ->name('stock.wastage');

Route::post('/wastage', [WastageController::class, 'store'])
    ->name('stock.wastage.store');

Route::get('/wastage/{wastage}', [WastageController::class, 'show'])
    ->name('stock.wastage.show');
// ORDER MANAGEMENT
        // ==========================================

        Route::resource('orders', OrderController::class);

        // CUSTOM CAKE ORDER MANAGEMENT
        Route::get('/custom-cake-orders', [CustomCakeOrderController::class, 'index'])
            ->name('custom-cake-orders.index');
        Route::get('/custom-cake-orders/create', [CustomCakeOrderController::class, 'create'])
            ->name('custom-cake-orders.create');
        Route::post('/custom-cake-orders', [CustomCakeOrderController::class, 'store'])
            ->name('custom-cake-orders.store');

        Route::get('/custom-cake-orders/{id}/edit', [CustomCakeOrderController::class, 'edit'])
            ->name('custom-cake-orders.edit');

        Route::put('/custom-cake-orders/{id}', [CustomCakeOrderController::class, 'update'])
            ->name('custom-cake-orders.update');
        Route::get('/custom-cake-orders/{id}', [CustomCakeOrderController::class, 'show'])
            ->name('custom-cake-orders.show');
        Route::post('/custom-cake-orders/{id}/quotation', [CustomCakeOrderController::class, 'saveQuotation'])
            ->name('custom-cake-orders.quotation.save');

        Route::post('/custom-cake-orders/{id}/quotation/send', [CustomCakeOrderController::class, 'sendQuotation'])
            ->name('custom-cake-orders.quotation.send');

        Route::patch('/custom-cake-orders/{id}/status', [CustomCakeOrderController::class, 'updateStatus'])
            ->name('custom-cake-orders.status.update');


        // ==========================================
        // POS BILLING MODULE
        // ==========================================

        Route::prefix('pos')
            ->name('pos.')
            ->controller(POSController::class)
            ->group(function () {

                // POS Dashboard
                Route::get('/', 'index')->name('index');

              // Create Walk-in Customer
          Route::post('/customers', 'storeCustomer')->name('customers.store');

                  // POS Checkout
                  Route::post('/checkout', 'checkout')->name('checkout');

                // POS Invoice
                Route::get('/invoice/{order}', 'invoice')->name('invoice');

                // New Bill
                Route::get('/new-bill', 'newBill')->name('new-bill');

                // Sales History
                Route::get('/sales-history', 'sales')->name('sales');

                // Held Bills
                Route::get('/held-bills', 'heldBills')->name('held-bills');
                Route::post('/held-bills', 'storeHeldBill')->name('held-bills.store');
                Route::get('/held-bills/{heldBill}/resume', 'resumeHeldBill')->name('held-bills.resume');
                Route::delete('/held-bills/{heldBill}', 'deleteHeldBill')->name('held-bills.delete');

                // POS Settings
                Route::get('/settings', 'settings')->name('settings');
                Route::post('/settings', 'updateSettings')->name('settings.update');

            });

        // CUSTOMER MANAGEMENT
        Route::get('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'index'])
            ->middleware('permission:customers.view')
            ->name('customers.index');

        Route::get('/customers/create', [\App\Http\Controllers\Admin\CustomerController::class, 'create'])
            ->middleware('permission:customers.create')
            ->name('customers.create');

        Route::post('/customers', [\App\Http\Controllers\Admin\CustomerController::class, 'store'])
            ->middleware('permission:customers.create')
            ->name('customers.store');

        Route::get('/customers/{id}/edit', [\App\Http\Controllers\Admin\CustomerController::class, 'edit'])
            ->middleware('permission:customers.update')
            ->name('customers.edit');

        Route::put('/customers/{id}', [\App\Http\Controllers\Admin\CustomerController::class, 'update'])
            ->middleware('permission:customers.update')
            ->name('customers.update');

        Route::get('/customers/{id}', [\App\Http\Controllers\Admin\CustomerController::class, 'show'])
            ->middleware('permission:customers.view')
            ->name('customers.show');

        // CUSTOMER LEDGER
        Route::get('/customer-ledger', [\App\Http\Controllers\Admin\CustomerLedgerController::class, 'index'])
            ->middleware('permission:customers.view')
            ->name('customer-ledger.index');

        Route::get('/customer-ledger/{id}', [\App\Http\Controllers\Admin\CustomerLedgerController::class, 'show'])
            ->middleware('permission:customers.view')
            ->name('customer-ledger.show');
        // CUSTOMER PAYMENTS
        Route::get('/customer-payments', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'index'])
            ->middleware('permission:customers.view')
            ->name('customer-payments.index');

        Route::post('/customer-payments', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'store'])
            ->middleware('permission:customers.update')
            ->name('customer-payments.store');

        Route::get('/customer-payments/history', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'history'])
            ->middleware('permission:customers.view')
            ->name('customer-payments.history');
        // SUPPLIER MANAGEMENT
        Route::resource('suppliers', SupplierController::class)->except(['destroy']);

// SUPPLIER PURCHASE MANAGEMENT
Route::prefix('supplier-purchases')
    ->name('supplier-purchases.')
    ->controller(SupplierPurchaseController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('/{supplierPurchase}/receive', 'receive')->name('receive');
        Route::post('/{supplierPurchase}/cancel', 'cancel')->name('cancel');
        Route::get('/{supplierPurchase}', 'show')->name('show');
    });
        // ==========================================
        // EMPLOYEE MANAGEMENT
        // ==========================================

        Route::resource('employees', EmployeeController::class);


        // EMPLOYEE PAYMENT MANAGEMENT
        Route::get('/employee-payments', [EmployeePaymentController::class, 'index'])->name('employee-payments.index');
        Route::get('/employee-payments/create', [EmployeePaymentController::class, 'create'])->name('employee-payments.create');
        Route::post('/employee-payments', [EmployeePaymentController::class, 'store'])->name('employee-payments.store');
        Route::get('/employee-payments/{payment}', [EmployeePaymentController::class, 'show'])->whereNumber('payment')->name('employee-payments.show');
        // ==========================================

// ==========================================
// SALES & FINANCIAL REPORTS
// ==========================================

Route::prefix('reports')
    ->name('reports.')
    ->middleware('permission:reports.view')
    ->controller(ReportController::class)
    ->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');

        Route::get('/daily', 'daily')->name('daily');
        Route::get('/daily/{date}/pdf', 'dailyDetailsPdf')->name('daily.details.pdf');
        Route::get('/daily/{date}', 'dailyDetails')->name('daily.details');
        Route::get('/monthly/{month}/pdf', 'monthlyDetailsPdf')->name('monthly.details.pdf');
        Route::get('/monthly/{month}', 'monthlyDetails')->name('monthly.details');
        Route::get('/monthly', 'monthly')->name('monthly');
        Route::get('/products', 'products')->name('products');
        Route::get('/branches', 'branches')->name('branches');
          Route::get('/payments', 'payments')->name('payments');
          Route::get('/transactions', 'transactions')->name('transactions');
          Route::get('/profit-loss', 'profitLoss')->name('profit-loss');
    });
        // EXPENSE MANAGEMENT
        // ==========================================

        Route::get('/expenses', [ExpenseController::class, 'index'])
            ->name('expenses.index');

        Route::get('/expenses/create', [ExpenseController::class, 'create'])
            ->name('expenses.create');

        Route::get('/expenses/categories/create', [ExpenseController::class, 'createCategory'])
            ->name('expenses.categories.create');

        Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])
            ->whereNumber('id')
            ->name('expenses.edit');

        Route::get('/expenses/{id}', [ExpenseController::class, 'show'])
            ->whereNumber('id')
            ->name('expenses.show');

        Route::get('/expenses/export', [ExpenseController::class, 'export'])
            ->name('expenses.export');

        Route::post('/expenses', [ExpenseController::class, 'store'])
            ->name('expenses.store');

        Route::put('/expenses/{id}', [ExpenseController::class, 'update'])
            ->name('expenses.update');

        Route::patch('/expenses/{id}/status', [ExpenseController::class, 'updateStatus'])
            ->name('expenses.status');

        Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])
            ->name('expenses.destroy');

        // EXPENSE CATEGORY MANAGEMENT
        Route::post('/expenses/categories', [ExpenseController::class, 'storeCategory'])
            ->name('expenses.categories.store');

        Route::put('/expenses/categories/{id}', [ExpenseController::class, 'updateCategory'])
            ->name('expenses.categories.update');

        Route::delete('/expenses/categories/{id}', [ExpenseController::class, 'destroyCategory'])
            ->name('expenses.categories.destroy');

        // ==========================================
        // BRANCH DELIVERY AREA MANAGEMENT
        // ==========================================

        Route::get('/delivery-areas', [DeliveryAreaController::class, 'index'])
            ->middleware('permission:branches.manage')
            ->name('delivery-areas.index');

        Route::post('/delivery-areas', [DeliveryAreaController::class, 'store'])
            ->middleware('permission:branches.manage')
            ->name('delivery-areas.store');

        Route::put('/delivery-areas/{id}', [DeliveryAreaController::class, 'update'])
            ->whereNumber('id')
            ->middleware('permission:branches.manage')
            ->name('delivery-areas.update');

        Route::patch('/delivery-areas/{id}/status', [DeliveryAreaController::class, 'toggleStatus'])
            ->whereNumber('id')
            ->middleware('permission:branches.manage')
            ->name('delivery-areas.status');

        Route::delete('/delivery-areas/{id}', [DeliveryAreaController::class, 'destroy'])
            ->whereNumber('id')
            ->middleware('permission:branches.manage')
            ->name('delivery-areas.destroy');

        // ==========================================
        // RECIPE MANAGEMENT
        // ==========================================

        Route::get('/recipes/batch-calculator', [RecipeController::class, 'batchCalculator'])
            ->name('recipes.batch-calculator');

        Route::get('/recipes/{recipe}/versions', [RecipeController::class, 'versionHistory'])
            ->name('recipes.versions');

        Route::resource('recipes', RecipeController::class);
        // ==========================================
        // COUPON MANAGEMENT
        // ==========================================

        Route::get('/coupons', [CouponController::class, 'index'])
            ->middleware('permission:coupons.view')
            ->name('coupons.index');

        Route::get('/coupons/create', [CouponController::class, 'create'])
            ->middleware('permission:coupons.create')
            ->name('coupons.create');

        Route::post('/coupons', [CouponController::class, 'store'])
            ->middleware('permission:coupons.create')
            ->name('coupons.store');

        Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])
            ->middleware('permission:coupons.update')
            ->name('coupons.edit');

        Route::put('/coupons/{coupon}', [CouponController::class, 'update'])
            ->middleware('permission:coupons.update')
            ->name('coupons.update');

        Route::patch('/coupons/{coupon}/status', [CouponController::class, 'toggleStatus'])
            ->middleware('permission:coupons.update')
            ->name('coupons.status');

        Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])
            ->middleware('permission:coupons.delete')
            ->name('coupons.destroy');

        Route::get('/coupons/{coupon}', [CouponController::class, 'show'])
            ->middleware('permission:coupons.view')
            ->name('coupons.show');
        // ADMIN PROFILE
        Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])
            ->name('profile.update');
});
// ==========================================
// CUSTOMER WEBSITE
// ==========================================

// Home Page
Route::get('/shop', [ShopController::class, 'home'])->name('customer.home');
// Custom Cake Booking
Route::get('/custom-cake-booking', function () {
    return view('customer.custom-cake.booking');
})->middleware('auth:customer')->name('customer.custom-cake-orders.create');
Route::post('/custom-cake-booking', [CustomerCustomCakeOrderController::class, 'store'])->middleware('auth:customer')->name('customer.custom-cake-orders.store');
// Customer Account
Route::get('/shop/account', [CustomerAuthController::class, 'account'])
    ->middleware('auth:customer')
    ->name('customer.account');

// Customer Custom Cake Quotation Response
Route::post('/shop/account/custom-cake-orders/{id}/accept', [CustomerCustomCakeOrderController::class, 'acceptQuotation'])
    ->middleware('auth:customer')
    ->name('customer.custom-cake-orders.accept');

Route::post('/shop/account/custom-cake-orders/{id}/reject', [CustomerCustomCakeOrderController::class, 'rejectQuotation'])
    ->middleware('auth:customer')
    ->name('customer.custom-cake-orders.reject');

// Customer My Orders & Order Tracking
Route::middleware('auth:customer')->group(function () {

    // Customer Shopping Cart
    Route::get('/shop/cart', [CartController::class, 'index'])
        ->name('customer.cart.index');

    Route::post('/shop/cart/add', [CartController::class, 'add'])
        ->name('customer.cart.add');

    Route::patch('/shop/cart/{id}', [CartController::class, 'update'])
        ->whereNumber('id')
        ->name('customer.cart.update');

    Route::delete('/shop/cart/{id}', [CartController::class, 'remove'])
        ->whereNumber('id')
        ->name('customer.cart.remove');

    // Razorpay Online Payment
    Route::post('/shop/payment/razorpay/create/{order}', [RazorpayPaymentController::class, 'createOrder'])
        ->whereNumber('order')
        ->name('customer.payment.razorpay.create');

    Route::post('/shop/payment/razorpay/verify', [RazorpayPaymentController::class, 'verifyPayment'])
        ->name('customer.payment.razorpay.verify');

    // Customer Checkout
    Route::get('/shop/checkout', [CustomerCheckoutController::class, 'index'])
        ->name('customer.checkout.index');

    Route::post('/shop/checkout', [CustomerCheckoutController::class, 'store'])
        ->name('customer.checkout.store');

    Route::get('/shop/my-orders', [CustomerOrderController::class, 'index'])
        ->name('customer.orders.index');

    Route::get('/shop/my-orders/{id}', [CustomerOrderController::class, 'show'])
        ->whereNumber('id')
        ->name('customer.orders.show');

    Route::get('/shop/my-orders/{id}/track', [CustomerOrderController::class, 'track'])
        ->whereNumber('id')
        ->name('customer.orders.track');

    Route::get('/shop/track-order', [CustomerOrderController::class, 'latestTrack'])
        ->name('customer.orders.track.latest');

});

// // Customer Authentication
Route::get('/shop/login', [CustomerAuthController::class, 'showLogin'])
    ->name('customer.login');

Route::post('/shop/login', [CustomerAuthController::class, 'login'])
    ->name('customer.login.submit');

Route::get('/shop/register', [CustomerAuthController::class, 'showRegister'])
    ->name('customer.register');

Route::post('/shop/register', [CustomerAuthController::class, 'register'])
    ->name('customer.register.submit');

Route::post('/shop/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth:customer')
    ->name('customer.logout');
// Customer Branch Selection
Route::post('/shop/select-branch', [ShopController::class, 'selectBranch'])
    ->name('customer.branch.select');

// Categories Page
Route::get('/shop/categories', [ShopController::class, 'categories'])->name('customer.categories');

// Products Page
// Live Product Search Suggestions
Route::get('/shop/product-search', [ShopController::class, 'searchSuggestions'])
    ->name('customer.products.search');

Route::get('/shop/products', [ShopController::class, 'products'])
    ->name('customer.products');

// About Us Page
Route::get('/shop/about', function () {
    return view('customer.about');
})->name('customer.about');

// Contact Page
Route::get('/shop/contact', function () {
    $branchId = session('customer_branch_id');
    $branch = $branchId ? \App\Models\Branch::find($branchId) : null;

    $companyId = $branch?->company_id;

    if (!$companyId) {
        $companyId = \App\Models\Company::where('company_code', 'DELIGHT')
            ->where('is_active', true)
            ->value('id');
    }

    $websiteSetting = $companyId
        ? \App\Models\WebsiteSetting::where('company_id', $companyId)->first()
        : null;

    return view('customer.contact', compact('websiteSetting'));
})->name('customer.contact');
// ==========================================
// DEFAULT ROUTE
// ==========================================

Route::get('/', function () {
    return redirect()->route('super-admin.dashboard');
});




















Route::get('/super-admin/branches/create', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'create'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.create');

Route::post('/super-admin/branches', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'store'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.store');

Route::get('/super-admin/branches/{id}/edit', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'edit'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.edit');

Route::put('/super-admin/branches/{id}', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'update'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.update');

Route::delete('/super-admin/branches/{id}', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'destroy'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.destroy');

Route::get('/super-admin/branches/{id}', [
    \App\Http\Controllers\SuperAdmin\BranchController::class,
    'show'
])->middleware(['auth:web', 'require.admin.2fa'])
  ->name('super-admin.branches.show');


