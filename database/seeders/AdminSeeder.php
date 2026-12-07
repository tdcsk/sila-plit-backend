<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Admin\Domain\Admin;
use App\Admin\Domain\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::query()->updateOrCreate(
            ['email' => 'admin@local.dev'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('admin123'),
                'permissions' => [
                    'platform.index' => true,
                    'platform.systems.roles' => true,
                    'platform.systems.users' => true,
                    'platform.systems.attachment' => true,
                    'platform.admins.view' => true,
                    'platform.admins.edit' => true,
                    'platform.roles.view' => true,
                    'platform.roles.edit' => true,
                    'platform.super_admin' => true,
                    'platform.settings.socials.view' => true,
                    'platform.settings.socials.edit' => true,
                    'platform.settings.regions.view' => true,
                    'platform.settings.regions.edit' => true,
                    'platform.requests.view' => true,
                    'platform.requests.edit' => true,
                    'platform.contacts.view' => true,
                    'platform.contacts.edit' => true,
                    'platform.catalog.categories.view' => true,
                    'platform.catalog.categories.edit' => true,
                    'platform.catalog.brands.view' => true,
                    'platform.catalog.brands.edit' => true,
                    'platform.catalog.materials.view' => true,
                    'platform.catalog.materials.edit' => true,
                    'platform.catalog.units.view' => true,
                    'platform.catalog.units.edit' => true,
                    'platform.catalog.price-lists.view' => true,
                    'platform.catalog.price-lists.edit' => true,
                    'platform.catalog.popular.view' => true,
                    'platform.catalog.popular.edit' => true,
                    'platform.catalog.sale.view' => true,
                    'platform.catalog.sale.edit' => true,
                ],
            ]
        );

        $role = Role::query()->updateOrCreate(
            ['slug' => 'super_admin'],
            [
                'name'        => 'Super Admin',
                'permissions' => [
                    'platform.systems.roles' => 1,
                    'platform.systems.users' => 1,
                    'platform.systems.attachment' => 1,
                    'platform.index' => 1,
                    'platform.super_admin' => true,
                    'platform.admins.view' => true,
                    'platform.admins.edit' => true,
                    'platform.roles.view' => true,
                    'platform.roles.edit' => true,
                    'platform.settings.socials.view' => true,
                    'platform.settings.socials.edit' => true,
                    'platform.settings.regions.view' => true,
                    'platform.settings.regions.edit' => true,
                    'platform.requests.view' => true,
                    'platform.requests.edit' => true,
                    'platform.contacts.view' => true,
                    'platform.contacts.edit' => true,
                    'platform.catalog.categories.view' => true,
                    'platform.catalog.categories.edit' => true,
                    'platform.catalog.brands.view' => true,
                    'platform.catalog.brands.edit' => true,
                    'platform.catalog.materials.view' => true,
                    'platform.catalog.materials.edit' => true,
                    'platform.catalog.units.view' => true,
                    'platform.catalog.units.edit' => true,
                    'platform.catalog.price-lists.view' => true,
                    'platform.catalog.price-lists.edit' => true,
                    'platform.catalog.popular.view' => true,
                    'platform.catalog.popular.edit' => true,
                    'platform.catalog.sale.view' => true,
                    'platform.catalog.sale.edit' => true,
                ],
            ]
        );

        $admin->roles()->syncWithoutDetaching([$role->id]);
    }
}
