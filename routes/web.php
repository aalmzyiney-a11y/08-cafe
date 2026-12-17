<?php
use App\Http\Controllers\Admin\{AuthController, CategoryController, DashboardController, DrinkSlideController,
    FeatureBandController, HeroSlideController, MenuItemController, PasswordController, SettingController};
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
// الصفحة العامة للموقع
Route::get('/', [HomeController::class,'index'])->name('home');
// لوحة الإدارة على رابط خاص، محمية بتسجيل الدخول وصلاحية المدير
Route::prefix('08-admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login.attempt');
    Route::middleware(['auth','admin'])->group(function () {
        Route::post('/logout', [AuthController::class,'logout'])->name('logout');
        Route::get('/', [DashboardController::class,'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('items', MenuItemController::class)->except('show');
        Route::resource('hero-slides', HeroSlideController::class)->except('show');
        Route::resource('drink-slides', DrinkSlideController::class)->except('show');
        Route::resource('feature-bands', FeatureBandController::class)->except('show');
        Route::get('/settings', [SettingController::class,'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class,'update'])->name('settings.update');
        Route::get('/password', [PasswordController::class,'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class,'update'])->name('password.update');
    });
});
