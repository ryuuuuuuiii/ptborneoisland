<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\SiteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Catalog & Company Website
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/profil-perusahaan', fn () => redirect()->to(route('home') . '#profil-perusahaan'))->name('company.profile');
Route::get('/katalog', [SiteController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product:slug}', [SiteController::class, 'productDetail'])->name('product.show');
Route::get('/ulasan', [SiteController::class, 'reviews'])->name('reviews.index');
Route::post('/ulasan', [SiteController::class, 'storeReview'])->name('reviews.store');
Route::get('/kontak', [SiteController::class, 'contact'])->name('contact');
Route::post('/kontak', [SiteController::class, 'storeInquiry'])->name('inquiry.store');
Route::get('/lacak', [SiteController::class, 'tracking'])->name('tracking.index');
Route::get('/bahasa/{locale}', function (Request $request, string $locale) {
    $lang = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
    $request->session()->put('locale', $lang);
    $cookie = cookie('site_locale', $lang, 60 * 24 * 365, '/', null, false, false, false, 'Lax');

    if ($request->expectsJson()) {
        return response()->json(['ok' => true, 'locale' => $lang])->withCookie($cookie);
    }

    return redirect()->back(fallback: route('home'))->withCookie($cookie);
})->whereIn('locale', ['id', 'en'])->name('locale.switch');
Route::get('/asisten-ai', [AiChatController::class, 'page'])->name('ai.page');
Route::post('/ai-chat', [AiChatController::class, 'send'])
    ->middleware('throttle:30,1')
    ->name('ai.chat');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Dashboard
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::delete('/products/{product}/images/{image}', [ProductController::class, 'destroyImage'])->name('products.images.destroy');

        Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
        Route::put('/videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
        Route::get('/inquiries/{inquiry}/tracking', [InquiryController::class, 'tracking'])->name('inquiries.tracking');
        Route::post('/inquiries/{inquiry}/tracking', [InquiryController::class, 'storeTracking'])->name('inquiries.tracking.store');
        Route::delete('/inquiries/{inquiry}/tracking/{log}', [InquiryController::class, 'destroyTrackingLog'])->name('inquiries.tracking.destroy');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::patch('/reviews/{review}/toggle-approve', [ReviewController::class, 'toggleApprove'])->name('reviews.toggle-approve');
        Route::patch('/reviews/{review}/toggle-feature', [ReviewController::class, 'toggleFeature'])->name('reviews.toggle-feature');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
