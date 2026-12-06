<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $available = array_keys(config('locales.supported', []));
    $locale = $request->getPreferredLanguage($available);

    return redirect()->route($locale.'.home');
})->name('root');

foreach (config('locales.supported', []) as $locale => $meta) {
    $paths = collect(config('locales.paths', []))
        ->map(fn (array $segments): string => $segments[$locale]);

    Route::prefix($locale)
        ->name($locale.'.')
        ->middleware(SetLocale::class.':'.$locale)
        ->group(function () use ($paths): void {
            Route::get('/', [PageController::class, 'home'])->name('home');
            Route::get($paths['products'], [PageController::class, 'products'])->name('products');
            Route::get($paths['products'].'/{product}', [PageController::class, 'product'])->name('product');
            Route::get($paths['use_cases'], [PageController::class, 'useCases'])->name('use_cases');
            Route::get($paths['app'], [PageController::class, 'app'])->name('app');
            Route::get($paths['quote'], [PageController::class, 'quote'])->name('quote');
            Route::post($paths['quote'], [ContactController::class, 'submitQuote'])->name('quote.submit');
            Route::get($paths['contact'], [PageController::class, 'contact'])->name('contact');
            Route::post($paths['contact'], [ContactController::class, 'submitContact'])->name('contact.submit');
        });
}

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
|
| The dashboard is intentionally not localized: it is only used by the shop
| team and keeps one predictable URL for bookmarks and monitoring.
|
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:6,1')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', fn () => redirect()->route('admin.products.index'))->name('dashboard');
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    });
});
