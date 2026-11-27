<?php

use App\Http\Controllers\AccountDeletionController;
use App\Http\Controllers\CooperativeRegistrationController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Web\BusinessTrainingController;
use App\Http\Controllers\Web\Conversation\ConversationController;
use App\Http\Controllers\Web\Conversation\MessageController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DeliveryAdmin\DeliveryController;
use App\Http\Controllers\Web\DeliveryAdmin\DriverController;
use App\Http\Controllers\Web\DeliveryAdmin\OrderAssignmentController;
use App\Http\Controllers\Web\IntellectualPropertyController;
use App\Http\Controllers\Web\LoanAssistanceController;
use App\Http\Controllers\Web\LoanScheduleController;
use App\Http\Controllers\Web\ShopManagementController;
use App\Http\Controllers\Web\ProductManagementController;
use App\Http\Controllers\Web\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Web\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Web\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Web\Seller\ReviewController as SellerReviewController;
use App\Http\Controllers\Web\Seller\SalesAnalyticsController as SellerSalesAnalyticsController;
use App\Http\Controllers\Web\Seller\SalesController as SellerSalesController;
use App\Http\Controllers\Web\Seller\ShopController as SellerShopController;
use App\Http\Controllers\Web\Seller\ShopConversationController as SellerShopConversationController;
use App\Http\Controllers\Web\SuperAdmin\AdminManagementController;
use App\Http\Controllers\Web\SuperAdmin\CoopMembershipController;
use App\Http\Controllers\Web\SupportChat\SupportChatController;
use App\Models\PrivacyPolicy;
use App\Models\TermsAndCondition;
use App\Models\UserType;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::inertia('/', 'Home', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::inertia('/about', 'landing/About')->name('about');
Route::inertia('/cooperatives', 'landing/Cooperatives')->name('cooperatives');
Route::get('/membership', [CooperativeRegistrationController::class, 'create'])->name('membership');
// Route::inertia('/news-media', 'landing/NewsMedia')->name('news-media');
Route::get('/privacy-policy', function () {
    $policy = PrivacyPolicy::query()->latest('id')->first();

    return Inertia::render('Privacy/Index', [
        'policy' => $policy,
    ]);
})->name('privacy');

Route::get('/news', [NewsController::class, 'index'])
    ->name('news');

Route::get('/news/details/{id}', [NewsController::class, 'show'])
    ->name('news.details');

Route::get('/join-us', function () {
    return Inertia::render('landing/JoinUs');
})->name('join-us');

Route::get('/terms-and-conditions', function () {
    $terms = TermsAndCondition::latest('id')->first();

    return Inertia::render('Terms/Index', [
        'terms' => $terms,
    ]);
});

Route::prefix('delete-account')->name('account-deletion.')->group(function () {
    Route::get('/', [AccountDeletionController::class, 'edit'])
        ->name('edit');
    Route::post('/identify', [AccountDeletionController::class, 'identify'])
        ->middleware('throttle:6,1')
        ->name('identify');
    Route::post('/otp/resend', [AccountDeletionController::class, 'resendOtp'])
        ->middleware('throttle:6,1')
        ->name('otp.resend');
    Route::post('/verify', [AccountDeletionController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('verify');
    Route::delete('/', [AccountDeletionController::class, 'destroy'])
        ->middleware('throttle:6,1')
        ->name('destroy');
    Route::post('/cancel', [AccountDeletionController::class, 'cancel'])
        ->name('cancel');
});

Route::prefix('cooperatives/register')->name('cooperatives.register.')->group(function () {
    Route::get('/', [CooperativeRegistrationController::class, 'create'])
        ->name('create');
    Route::post('/', [CooperativeRegistrationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('store');
    Route::post('/otp/resend', [CooperativeRegistrationController::class, 'resendOtp'])
        ->middleware('throttle:6,1')
        ->name('otp.resend');
    Route::post('/verify', [CooperativeRegistrationController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('verify');
    Route::post('/cancel', [CooperativeRegistrationController::class, 'cancel'])
        ->name('cancel');
});

Route::middleware([
    'auth',
    'seller',
])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])
            ->name('dashboard.index');

        Route::get('/shop/create', [SellerShopController::class, 'create'])
            ->name('shop.create');
        Route::post('/shop', [SellerShopController::class, 'store'])
            ->name('shop.store');
        Route::get('/shop/{shop:slug}/edit', [SellerShopController::class, 'edit'])
            ->name('shop.edit');
        Route::post('/shop/{shop:slug}', [SellerShopController::class, 'update'])
            ->name('shop.update');

        Route::get('/products', [SellerProductController::class, 'index'])
            ->name('products.index');
        Route::get('/products/create', [SellerProductController::class, 'create'])
            ->name('products.create');
        Route::get('/products/{product:slug}', [SellerProductController::class, 'show'])
            ->name('products.show');
        Route::post('/products', [SellerProductController::class, 'store'])
            ->name('products.store');
        Route::get('/products/{product:slug}/edit', [SellerProductController::class, 'edit'])
            ->name('products.edit');
        Route::post('/products/{product:slug}', [SellerProductController::class, 'update'])
            ->name('products.update');

        Route::get('/orders', [SellerOrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/orders/{order:order_number}', [SellerOrderController::class, 'show'])
            ->name('orders.show');
        Route::patch('/orders/{order}/action', [SellerOrderController::class, 'action'])
            ->name('orders.action');
        Route::patch('/orders/{order}/cancel', [SellerOrderController::class, 'cancel'])
            ->name('orders.cancel');

        Route::get('/sales', [SellerSalesController::class, 'index'])
            ->name('sales.index');
        Route::patch('/sales/{order}/action', [SellerSalesController::class, 'action'])
            ->name('sales.action');
        Route::get('/sales/analytics', [SellerSalesAnalyticsController::class, 'analytics'])
            ->name('sales.analytics');

        Route::get('/reviews', [SellerReviewController::class, 'index'])
            ->name('reviews.index');
        Route::patch('reviews/{review}/reply', [SellerReviewController::class, 'reply'])
            ->name('reviews.reply');

        // shop conversations
        Route::prefix('conversations')->name('conversations.')->group(function () {
            Route::get('/', [SellerShopConversationController::class, 'index'])->name('index');
            Route::get('{conversation}', [SellerShopConversationController::class, 'show'])->name('show');
            Route::post('{conversation}/messages', [SellerShopConversationController::class, 'storeMessage'])->name('messages.store');
        });

    });

Route::middleware([
    'auth',
    'role:'.UserType::SUPER_ADMIN,
])->group(function () {

    Route::get('/admin-management', [AdminManagementController::class, 'index'])
        ->name('admin-management.index');

    Route::get('/admin-management/users/{user}', [AdminManagementController::class, 'show'])
        ->name('admin-management.users.show');

    Route::post('/admin-management/users', [AdminManagementController::class, 'store'])
        ->name('admin-management.users.store');

    Route::patch('/admin-management/{user}/services', [AdminManagementController::class, 'updateServices'])
        ->name('admin-management.users.update-services');

    // Cooperative Membership Domain
    Route::middleware(['service_access:coop-membership'])->group(function () {

        Route::get('/coop-membership', [CoopMembershipController::class, 'index'])
            ->name('coop-membership.index');

        Route::get('/coop-membership/users/{user}', [CoopMembershipController::class, 'show'])
            ->name('coop-membership.users.show');

        Route::patch('/coop-membership/users/{user}/status', [CoopMembershipController::class, 'updateStatus'])
            ->name('coop-membership.users.update-status');

    });

});

Route::middleware([
    'auth',
    'role:'.UserType::SUPER_ADMIN.','.UserType::ADMIN,
])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // Business Training Domain
    Route::middleware(['service_access:business-training'])->group(function () {

        Route::get('/business-training', [BusinessTrainingController::class, 'index'])
            ->name('business-training.index');

        Route::post('/business-training/types', [BusinessTrainingController::class, 'storeType'])
            ->name('business-training.types.store');

        Route::get('/business-training/types/{type:slug}', [BusinessTrainingController::class, 'showType'])
            ->name('business-training.types.show');

        Route::patch('/business-training/types/{type:slug}', [BusinessTrainingController::class, 'updateType'])
            ->name('business-training.types.update');

        Route::delete('/business-training/types/{type:slug}', [BusinessTrainingController::class, 'destroyType'])
            ->name('business-training.types.destroy');

        Route::post('/business-training/types/{type:slug}/categories', [BusinessTrainingController::class, 'storeCategory'])
            ->name('business-training.categories.store');

        Route::get('/business-training/categories/{category:slug}/modules', [BusinessTrainingController::class, 'getCategoryModules'])
            ->name('business-training.modules.show');

        Route::patch('/business-training/categories/{category:slug}', [BusinessTrainingController::class, 'updateCategory'])
            ->name('business-training.categories.update');

        Route::delete('/business-training/categories/{category:slug}', [BusinessTrainingController::class, 'destroyCategory'])
            ->name('business-training.categories.destroy');
    });

    // Loan Assistance Domain
    Route::middleware(['service_access:loan-assistance'])->group(function () {
        Route::get('/loan-assistance', [LoanAssistanceController::class, 'index'])
            ->name('loan-assistance.index');

        Route::patch('/loan-assistance/{loan}/status', [LoanAssistanceController::class, 'updateStatus'])
            ->name('loan-assistance.update-status');

        Route::get('/loan-assistance/{loan}/schedule', [LoanScheduleController::class, 'index'])
            ->name('loan-assistance.schedule.index');

        Route::patch('/loan-assistance/settings', [LoanAssistanceController::class, 'updateSettings'])
            ->name('loan-assistance.settings.update');
    });

    // Intellectual Property Assistance Domain
    Route::middleware(['service_access:intellectual-property-assistance'])->group(function () {
        Route::get('/intellectual-property-assistance', [IntellectualPropertyController::class, 'index'])
            ->name('intellectual-property-assistance.index');

        Route::get('/intellectual-property-assistance/{property}', [IntellectualPropertyController::class, 'show'])
            ->name('intellectual-property-assistance.show');

        Route::patch('/intellectual-property-assistance/{property}/status', [IntellectualPropertyController::class, 'updateStatus'])
            ->name('intellectual-property-assistance.update-status');
    });

    // Conversation routes
    Route::prefix('admin/conversations')->name('conversations.')->group(function () {
        Route::get('{conversation}', [ConversationController::class, 'show'])->name('show');
        Route::post('{conversation}/messages', [MessageController::class, 'store'])->name('messages.store');
        Route::post('{conversation}/read', [ConversationController::class, 'markRead'])->name('read');
    });

    Route::prefix('admin/support-chat')->name('support-chat.')->group(function () {
        Route::get('/', [SupportChatController::class, 'index'])->name('index');
    });

    // Driver Management Domain
    Route::middleware(['service_access:driver-management'])->group(function () {

        // Drivers
        Route::get('/driver-management', [DriverController::class, 'index'])->name('delivery-admin.drivers.index');
        Route::post('/driver-management', [DriverController::class, 'store'])->name('delivery-admin.drivers.store');
        Route::get('/driver-management/{driver}', [DriverController::class, 'show'])->whereNumber('driver')->name('delivery-admin.drivers.show');

        // POST (not PATCH) so the photo upload works, same as your seller routes
        Route::post('/driver-management/{driver}', [DriverController::class, 'update'])->whereNumber('driver')->name('delivery-admin.drivers.update');
        Route::patch('/driver-management/{driver}/toggle-active', [DriverController::class, 'toggleActive'])->name('delivery-admin.drivers.toggle-active');
        Route::delete('/driver-management/{driver}', [DriverController::class, 'destroy'])->name('delivery-admin.drivers.destroy');

        // Dispatch board: orders by region / province / city / barangay, assign many orders
        Route::get('/driver-management/dispatch/orders', [OrderAssignmentController::class, 'index'])->name('delivery-admin.orders.index');
        Route::get('/driver-management/dispatch/eligible-drivers', [OrderAssignmentController::class, 'eligibleDrivers'])->name('delivery-admin.eligible-drivers');
        Route::post('/driver-management/dispatch/assignments', [OrderAssignmentController::class, 'assign'])->name('delivery-admin.assignments.store');

        // Assigned deliveries: monitor, reassign, unassign
        Route::get('/driver-management/dispatch/deliveries', [DeliveryController::class, 'index'])->name('delivery-admin.deliveries.index');
        Route::patch('/driver-management/dispatch/deliveries/{delivery}/reassign', [DeliveryController::class, 'reassign'])->name('delivery-admin.deliveries.reassign');
        Route::delete('/driver-management/dispatch/deliveries/{delivery}', [DeliveryController::class, 'unassign'])->name('delivery-admin.deliveries.unassign');
    });

    //  Online Store Domain
    Route::prefix('ccnph-online-store')->name('ccnph-online-store.')->group(function () {
        Route::get('/', [ShopManagementController::class, 'index'])->name('index');
        Route::get('/products', [ProductManagementController::class, 'index'])->name('products.index');
        Route::patch('/products/{product:slug}/national-status', [ProductManagementController::class, 'updateNationalStatus'])->name('products.update-national-status');
        Route::get('/products/{product:slug}', [ProductManagementController::class, 'show'])->name('products.show');
        Route::get('/{shop:slug}', [ShopManagementController::class, 'show'])->name('show');
    });

});

Route::middleware(['auth'])->group(function () {
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::post('read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    });
});

require __DIR__.'/settings.php';
