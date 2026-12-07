<?php

use App\Domain\Region\Http\Controllers\RegionController;
use App\Domain\Request\Http\Controllers\RequestMessageController;
use App\Domain\Social\Controllers\SocialLinkController;
use App\Domain\Catalog\Http\Controllers\CategoryController;
use App\Domain\Catalog\Http\Controllers\FilterController;
use App\Domain\Catalog\Http\Controllers\MainController;
use App\Domain\Catalog\Http\Controllers\NavigationController;
use App\Domain\Catalog\Http\Controllers\ProductController;
use App\Domain\Catalog\Http\Controllers\ProductSearchController;
use App\Domain\Catalog\Http\Controllers\SeoController;
use App\Domain\Catalog\Http\Controllers\SubcategoryController;
use App\Domain\Contact\Http\Controllers\ContactController;
use App\Domain\Order\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Все API работают через middleware 'api'.
| Локализация включена глобально для всех API.
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->middleware(['region.header'])->group(function () {
    Route::get('/social-links', [SocialLinkController::class, 'index']);

    Route::prefix('catalog')->group(function () {
        Route::get('/navigation', [NavigationController::class, 'index']);

        Route::prefix('main')->group(function () {
            Route::get('/', [MainController::class, 'index']);
            Route::get('/popular', [MainController::class, 'popular']);
            Route::get('/sale', [MainController::class, 'sale']);
        });

        Route::prefix('seo')->group(function () {
            Route::get('/site-map', [SeoController::class, 'index']);
            Route::post('encode', [SeoController::class, 'encode']);
            Route::get('decode/{slug}', [SeoController::class, 'decode']);
        });

        Route::prefix('categories')->group(function () {
            Route::get('/', [CategoryController::class, 'index']);
            Route::get('{slug}', [CategoryController::class, 'show']);

            Route::get('{slug}/subcategories', [SubcategoryController::class, 'index']);
        });

        Route::prefix('filters')->group(function () {
            Route::get('/', [FilterController::class, 'index']);
            Route::get('/brands', [FilterController::class, 'brands']);
            Route::get('/materials', [FilterController::class, 'materials']);
            Route::get('/dimensions', [FilterController::class, 'dimensions']);
            Route::get('/price', [FilterController::class, 'price']);
        });

        Route::prefix('subcategories')->group(function () {
            Route::get('{slug}', [SubcategoryController::class, 'show']);
        });

        Route::prefix('products')->group(function () {
            Route::get('/search', [ProductSearchController::class, 'search']);
            Route::post('subcategories/{slug}', [ProductController::class, 'bySubcategory']);
            Route::post('groups/{slug}', [ProductController::class, 'byGroup']);
            Route::get('/{slug}', [ProductController::class, 'show']);
        });
    });

    Route::prefix('request-messages')->group(function () {
        Route::post('/create', [RequestMessageController::class, 'store']);
    });

    Route::prefix('contacts')->group(function () {
        Route::get('/current', [ContactController::class, 'showCurrent']);
    });

    Route::prefix('orders')->group(function () {
        Route::post('/preview', [OrderController::class, 'preview']);
        Route::post('/place', [OrderController::class, 'place']);
    });

    Route::prefix('regions')->group(function () {
        Route::get('/', [RegionController::class, 'index']);
        Route::get('/current', [RegionController::class, 'current']);
        Route::get('/{code}', [RegionController::class, 'show']);
    });
});
