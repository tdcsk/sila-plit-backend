<?php

namespace App\Providers;

use App\Domain\Catalog\Models\Category;
use App\Domain\Catalog\Models\PriceListItem;
use App\Domain\Catalog\Models\Product;
use App\Domain\Catalog\Models\ProductGroup;
use App\Domain\Catalog\Models\Subcategory;
use App\Domain\Catalog\Models\Unit;
use App\Domain\Catalog\Observers\CategoryObserver;
use App\Domain\Catalog\Observers\PriceListItemObserver;
use App\Domain\Catalog\Observers\ProductGroupObserver;
use App\Domain\Catalog\Observers\ProductObserver;
use App\Domain\Catalog\Observers\SubcategoryObserver;
use App\Domain\Catalog\Observers\UnitObserver;
use App\Listeners\OptimizeUploadedImage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Orchid\Platform\Events\UploadFileEvent;
use Orchid\Attachment\Models\Attachment;
use App\Domain\Media\Observers\AttachmentObserver;
use App\Domain\Order\Services\OrderCalculator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->singleton(ImageManager::class, function () {
            return new ImageManager(new Driver());
        });
        $this->app->singleton(OrderCalculator::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        URL::forceScheme((config('app.env') === 'local' ? 'http' : 'https'));

        Attachment::observe(AttachmentObserver::class);

        Product::observe(ProductObserver::class);
        PriceListItem::observe(PriceListItemObserver::class);
        ProductGroup::observe(ProductGroupObserver::class);
        Subcategory::observe(SubcategoryObserver::class);
        Category::observe(CategoryObserver::class);
        Unit::observe(UnitObserver::class);

        Event::listen(
            UploadFileEvent::class,
            OptimizeUploadedImage::class,
        );
    }
}
