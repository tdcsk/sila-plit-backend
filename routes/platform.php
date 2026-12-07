<?php

declare(strict_types=1);

use App\Admin\Resources\Admin\Screens\AdminListScreen;
use App\Admin\Resources\Admin\Screens\AdminEditScreen;
use App\Admin\Resources\Role\Screens\RoleListScreen;
use App\Admin\Resources\Role\Screens\RoleEditScreen;
use App\Admin\Resources\Profile\Screens\AdminProfileScreen;
use App\Admin\Resources\Settings\Social\Screens\SocialLinkEditScreen;
use App\Admin\Resources\Settings\Social\Screens\SocialLinkListScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;
use App\Admin\Component\Base\LoginController;
use App\Admin\Resources\Catalog\Brand\Screens\BrandEditScreen;
use App\Admin\Resources\Catalog\Brand\Screens\BrandListScreen;
use App\Admin\Resources\Catalog\Category\Screens\CategoryEditScreen;
use App\Admin\Resources\Catalog\Category\Screens\CategoryListScreen;
use App\Admin\Resources\Catalog\Material\Screens\MaterialEditScreen;
use App\Admin\Resources\Catalog\Material\Screens\MaterialListScreen;
use App\Admin\Resources\Catalog\Popular\Screens\PopularProductsScreen;
use App\Admin\Resources\Catalog\PriceList\Screens\PriceListEditScreen;
use App\Admin\Resources\Catalog\PriceList\Screens\PriceListScreen;
use App\Admin\Resources\Catalog\Product\Screens\ProductEditScreen;
use App\Admin\Resources\Catalog\Product\Screens\ProductListScreen;
use App\Admin\Resources\Catalog\Product\Screens\ProductViewScreen;
use App\Admin\Resources\Catalog\ProductGroup\Screens\ProductGroupEditScreen;
use App\Admin\Resources\Catalog\ProductGroup\Screens\ProductGroupListScreen;
use App\Admin\Resources\Catalog\ProductMedia\Screens\ProductMediaScreen;
use App\Admin\Resources\Catalog\Sale\Screens\SaleProductsScreen;
use App\Admin\Resources\Catalog\Subcategory\Screens\SubcategoryEditScreen;
use App\Admin\Resources\Catalog\Subcategory\Screens\SubcategoryListScreen;
use App\Admin\Resources\Catalog\Unit\Screens\UnitEditScreen;
use App\Admin\Resources\Catalog\Unit\Screens\UnitListScreen;
use App\Admin\Resources\Orders\Screens\OrderListScreen;
use App\Admin\Resources\Orders\Screens\OrderViewScreen;
use App\Admin\Resources\Requests\RequestMessage\Screens\RequestMessageListScreen;
use App\Admin\Resources\Requests\RequestMessage\Screens\RequestMessageViewScreen;
use App\Admin\Resources\Settings\Contacts\Screens\ContactEditScreen;
use App\Admin\Resources\Settings\Contacts\Screens\ContactListScreen;
use App\Admin\Resources\Settings\Contacts\Screens\ContactOfficeEditScreen;
use App\Admin\Resources\Settings\Contacts\Screens\ContactViewScreen;
use App\Admin\Resources\Settings\Region\Screens\RegionEditScreen;
use App\Admin\Resources\Settings\Region\Screens\RegionListScreen;
use App\Domain\Catalog\Models\Subcategory;

/*
|--------------------------------------------------------------------------
| Dashboard Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the need "dashboard" middleware group. Now create something great!
|
*/

Route::get('/main', function(){
    return redirect('/admin/profile');
});

Route::post('logout', [LoginController::class, 'logout'])
    ->name('platform.logout');

Route::screen('profile', AdminProfileScreen::class)
    ->name('platform.profile')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(__('platform.profile.title'), route('platform.profile'))
    );
/*
|--------------------------------------------------------------------------
| Catalogs
|--------------------------------------------------------------------------
*/
Route::screen('catalog/categories', CategoryListScreen::class)
    ->name('platform.catalog.categories')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.categories.screens.list.title'),
                route('platform.catalog.categories')
            )
    );

Route::screen('catalog/categories/create', CategoryEditScreen::class)
    ->name('platform.catalog.categories.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.catalog.categories')
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/categories/{category}/edit', CategoryEditScreen::class)
    ->name('platform.catalog.categories.edit')
    ->breadcrumbs(fn (Trail $trail, $category) =>
        $trail
            ->parent('platform.catalog.categories')
            ->push(
                __('platform.common.edit') . ': ' . $category->h1
            )
    );

Route::screen('catalog/categories/{category}/subcategories', SubcategoryListScreen::class)
    ->name('platform.catalog.subcategories')
    ->breadcrumbs(fn (Trail $trail, $category) =>
        $trail
            ->parent('platform.catalog.categories')
            ->push(__('platform.catalog.subcategories.screens.list.title'), route('platform.catalog.subcategories', $category))
    );

Route::screen('catalog/categories/{category}/subcategories/create', SubcategoryEditScreen::class)
    ->name('platform.catalog.subcategories.create')
    ->breadcrumbs(fn (Trail $trail, $category) =>
        $trail
            ->parent('platform.catalog.subcategories', $category)
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/categories/{category}/subcategories/{subcategory}/edit', SubcategoryEditScreen::class)
    ->name('platform.catalog.subcategories.edit')
    ->breadcrumbs(fn (Trail $trail, $category, $subcategory) =>
        $trail
            ->parent('platform.catalog.subcategories', $category)
            ->push(
                __('platform.common.edit') . ': ' . $subcategory->h1
            )
    );

Route::screen('catalog/brands', BrandListScreen::class)
    ->name('platform.catalog.brands')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.brands.screens.list.title'),
                route('platform.catalog.brands')
            )
    );

Route::screen('catalog/brands/create', BrandEditScreen::class)
    ->name('platform.catalog.brands.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.catalog.brands')
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/brands/{brand}/edit', BrandEditScreen::class)
    ->name('platform.catalog.brands.edit')
    ->breadcrumbs(fn (Trail $trail, $brand) =>
        $trail
            ->parent('platform.catalog.brands')
            ->push(
                __('platform.common.edit') . ': ' . $brand->title
            )
    );

Route::screen('catalog/materials', MaterialListScreen::class)
    ->name('platform.catalog.materials')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.materials.screens.list.title'),
                route('platform.catalog.materials')
            )
    );

Route::screen('catalog/materials/create', MaterialEditScreen::class)
    ->name('platform.catalog.materials.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.catalog.materials')
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/materials/{material}/edit', MaterialEditScreen::class)
    ->name('platform.catalog.materials.edit')
    ->breadcrumbs(fn (Trail $trail, $material) =>
        $trail
            ->parent('platform.catalog.materials')
            ->push(
                __('platform.common.edit') . ': ' . $material->title
            )
    );

Route::screen('catalog/units', UnitListScreen::class)
    ->name('platform.catalog.units')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.units.screens.list.title'),
                route('platform.catalog.units')
            )
    );

Route::screen('catalog/units/create', UnitEditScreen::class)
    ->name('platform.catalog.units.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.catalog.units')
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/units/{unit}/edit', UnitEditScreen::class)
    ->name('platform.catalog.units.edit')
    ->breadcrumbs(fn (Trail $trail, $unit) =>
        $trail
            ->parent('platform.catalog.units')
            ->push(
                __('platform.common.edit') . ': ' . $unit->title
            )
    );

Route::screen('catalog/subcategories/{subcategory}/groups', ProductGroupListScreen::class)
    ->name('platform.catalog.product_groups')
    ->breadcrumbs(function (Trail $trail, $subcategory) {
        if (!$subcategory instanceof Subcategory) {
            $subcategory = Subcategory::query()
                ->where('id', $subcategory)
                ->orWhere('slug', $subcategory)
                ->firstOrFail();
        }

        return $trail
            ->parent('platform.catalog.subcategories', $subcategory->category)
            ->push(
                $subcategory->h1,
                route('platform.catalog.subcategories.edit', [
                    'category'    => $subcategory->category,
                    'subcategory' => $subcategory,
                ])
            )
            ->push(
                __('platform.catalog.product_groups.screens.list.title'),
                route('platform.catalog.product_groups', $subcategory)
            );
    });

Route::screen('catalog/subcategories/{subcategory}/groups/create', ProductGroupEditScreen::class)
    ->name('platform.catalog.product_groups.create')
    ->breadcrumbs(fn (Trail $trail, $subcategory) =>
        $trail
            ->parent('platform.catalog.product_groups', $subcategory)
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/subcategories/{subcategory}/groups/{group}/edit', ProductGroupEditScreen::class)
    ->name('platform.catalog.product_groups.edit')
    ->breadcrumbs(fn (Trail $trail, $subcategory, $group) =>
        $trail
            ->parent('platform.catalog.product_groups', $subcategory)
            ->push(
                __('platform.common.edit') . ': ' . $group->title
            )
    );

Route::screen('catalog/subcategories/{subcategory}/products', ProductListScreen::class)
    ->name('platform.catalog.products')
    ->breadcrumbs(function (Trail $trail, $subcategory) {
        if (!$subcategory instanceof Subcategory) {
            $subcategory = Subcategory::query()
                ->where('id', $subcategory)
                ->orWhere('slug', $subcategory)
                ->with('category')
                ->firstOrFail();
        }

        return $trail
            ->parent('platform.catalog.subcategories', $subcategory->category)
            ->push(
                $subcategory->h1,
                route('platform.catalog.subcategories.edit', [
                    'category'    => $subcategory->category,
                    'subcategory' => $subcategory,
                ])
            )
            ->push(
                __('platform.catalog.products.screens.list.title'),
                route('platform.catalog.products', $subcategory)
            );
    });

Route::screen('catalog/subcategories/{subcategory}/products/create', ProductEditScreen::class)
    ->name('platform.catalog.products.create')
    ->breadcrumbs(fn (Trail $trail, $subcategory) =>
        $trail
            ->parent('platform.catalog.products', $subcategory)
            ->push(__('platform.common.create'))
    );

Route::screen('catalog/subcategories/{subcategory}/products/{product}/edit', ProductEditScreen::class)
    ->name('platform.catalog.products.edit')
    ->breadcrumbs(fn (Trail $trail, $subcategory, $product) =>
        $trail
            ->parent('platform.catalog.products', $subcategory)
            ->push(
                __('platform.common.edit') . ': ' . $product->h1
            )
    );

Route::screen('catalog/subcategories/{subcategory}/products/{product}/media', ProductMediaScreen::class)
    ->name('platform.catalog.products.media')
    ->breadcrumbs(fn (Trail $trail, $subcategory, $product) =>
        $trail
            ->parent('platform.catalog.products', $subcategory)
            ->push(__('platform.catalog.product_media.title'))
    );

Route::screen('catalog/price-lists', PriceListScreen::class)
    ->name('platform.catalog.price-lists')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.price_lists.screens.list.title'),
                route('platform.catalog.price-lists')
            )
    );

Route::screen('catalog/price-lists/{priceList}', PriceListEditScreen::class)
    ->name('platform.catalog.price-lists.edit')
    ->breadcrumbs(fn (Trail $trail, $priceList) =>
        $trail
            ->parent('platform.catalog.price-lists')
            ->push(
                __('platform.catalog.price_lists.screens.edit.title'),
                route('platform.catalog.price-lists.edit', $priceList)
            )
    );

Route::screen('catalog/subcategories/{subcategory}/products/{product}', ProductViewScreen::class)
    ->name('platform.catalog.products.view')
    ->breadcrumbs(fn (Trail $trail, $subcategory, $product) =>
        $trail
            ->parent('platform.catalog.products', $subcategory)
            ->push(
                $product->h1,
                route('platform.catalog.products.view', [
                    'subcategory' => $subcategory,
                    'product' => $product,
                ])
            )
    );

Route::screen('catalog/popular', PopularProductsScreen::class)
    ->name('platform.catalog.popular')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.popular.title'),
                route('platform.catalog.popular')
            )
    );

Route::screen('catalog/sale', SaleProductsScreen::class)
    ->name('platform.catalog.sale')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.catalog.sale.title'),
                route('platform.catalog.sale')
            )
    );
/*
|--------------------------------------------------------------------------
| Requests
|--------------------------------------------------------------------------
*/

Route::screen('contacts', ContactListScreen::class)
    ->name('platform.contacts')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.contacts.screens.list.title'),
                route('platform.contacts')
            )
    );

Route::screen('contacts/create', ContactEditScreen::class)
    ->name('platform.contacts.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.contacts')
            ->push(__('platform.common.create'))
    );

Route::screen('contacts/{contact}/edit', ContactEditScreen::class)
    ->name('platform.contacts.edit')
    ->breadcrumbs(fn (Trail $trail, $contact) =>
        $trail
            ->parent('platform.contacts')
            ->push(__('platform.common.edit') . ': ' . $contact->region?->name)
    );

Route::screen('contacts/{contact}/view', ContactViewScreen::class)
    ->name('platform.contacts.view')
    ->breadcrumbs(fn (Trail $trail, $contact) =>
        $trail
            ->parent('platform.contacts')
            ->push(__('platform.common.view') . ': ' . $contact->region?->name)
    );

Route::screen('requests', RequestMessageListScreen::class)
    ->name('platform.requests')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.requests.screens.list.title'),
                route('platform.requests')
            )
    );

Route::screen('requests/{request}/view', RequestMessageViewScreen::class)
    ->name('platform.requests.view')
    ->breadcrumbs(fn (Trail $trail, $request) =>
        $trail
            ->parent('platform.requests')
            ->push(__('platform.common.view') . ': ' . $request->name)
    );

Route::screen('contacts/{contact}/offices/create', ContactOfficeEditScreen::class)
    ->name('platform.contacts.offices.create')
    ->breadcrumbs(fn (Trail $trail, $contact) =>
        $trail
            ->parent('platform.contacts.view', $contact)
            ->push(__('platform.contacts.offices.actions.create'))
    );

Route::screen('contacts/{contact}/offices/{office}/edit', ContactOfficeEditScreen::class)
    ->name('platform.contacts.offices.edit')
    ->breadcrumbs(fn (Trail $trail, $contact, $office) =>
        $trail
            ->parent('platform.contacts.view', $contact)
            ->push(__('platform.common.edit') . ': ' . $office->name)
    );
/*
|--------------------------------------------------------------------------
| Orders
|--------------------------------------------------------------------------
*/

Route::screen('orders', OrderListScreen::class)
    ->name('platform.orders')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.orders.screens.list.title'),
                route('platform.orders')
            )
    );

Route::screen('orders/{order}/view', OrderViewScreen::class)
    ->name('platform.orders.view')
    ->breadcrumbs(fn (Trail $trail, $order) =>
        $trail
            ->parent('platform.orders')
            ->push(__('platform.common.view') . ' #' . $order->id)
    );

/*
|--------------------------------------------------------------------------
| Settings
|--------------------------------------------------------------------------
*/

Route::screen('settings/regions', RegionListScreen::class)
    ->name('platform.settings.regions')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.regions.screens.list.title'),
                route('platform.settings.regions')
            )
    );

Route::screen('settings/regions/create', RegionEditScreen::class)
    ->name('platform.settings.regions.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.settings.regions')
            ->push(__('platform.common.action.create'))
    );

Route::screen('settings/regions/{region}/edit', RegionEditScreen::class)
    ->name('platform.settings.regions.edit')
    ->breadcrumbs(fn (Trail $trail, $region) =>
        $trail
            ->parent('platform.settings.regions')
            ->push(
                __('platform.common.action.edit') . ': ' . $region->name
            )
    );

Route::screen('settings/socials', SocialLinkListScreen::class)
    ->name('platform.settings.socials')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(__('platform.socials.screens.list.title'), route('platform.settings.socials'))
    );

Route::screen('settings/socials/create', SocialLinkEditScreen::class)
    ->name('platform.settings.socials.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.settings.socials')
            ->push(__('platform.common.action.create'))
    );

Route::screen('settings/socials/{social}/edit', SocialLinkEditScreen::class)
    ->name('platform.settings.socials.edit')
    ->breadcrumbs(fn (Trail $trail, $social) =>
        $trail
            ->parent('platform.settings.socials')
            ->push(__('platform.common.action.edit') . ': ' . $social->name)
    );

/*
|--------------------------------------------------------------------------
| Admins
|--------------------------------------------------------------------------
*/

Route::screen('admins', AdminListScreen::class)
    ->name('platform.admins')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.admins.screens.list.title'),
                route('platform.admins')
            )
    );

Route::screen('admins/create', AdminEditScreen::class)
    ->name('platform.admins.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.admins')
            ->push(__('platform.common.action.create'))
    );

Route::screen('admins/{admin}/edit', AdminEditScreen::class)
    ->name('platform.admins.edit')
    ->breadcrumbs(fn (Trail $trail, $admin) =>
        $trail
            ->parent('platform.admins')
            ->push(
                __('platform.common.action.edit') . ': ' . $admin->name
            )
    );


/*
|--------------------------------------------------------------------------
| Roles
|--------------------------------------------------------------------------
*/

Route::screen('roles', RoleListScreen::class)
    ->name('platform.roles')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.index')
            ->push(
                __('platform.roles.screens.list.title'),
                route('platform.roles')
            )
    );

Route::screen('roles/create', RoleEditScreen::class)
    ->name('platform.roles.create')
    ->breadcrumbs(fn (Trail $trail) =>
        $trail
            ->parent('platform.roles')
            ->push(__('platform.common.action.create'))
    );

Route::screen('roles/{role}', RoleEditScreen::class)
    ->name('platform.roles.edit')
    ->breadcrumbs(fn (Trail $trail, $role) =>
        $trail
            ->parent('platform.roles')
            ->push($role->name)
    );
