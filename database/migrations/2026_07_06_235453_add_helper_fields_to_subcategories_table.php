<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subcategories', function (Blueprint $table): void {
            $table->string('helper_title')
                ->nullable()
                ->after('seo_description');

            $table->text('helper_description')
                ->nullable()
                ->after('helper_title');

            $table->json('helper_list')
                ->nullable()
                ->after('helper_description');
        });
    }

    public function down(): void
    {
        Schema::table('subcategories', function (Blueprint $table): void {
            $table->dropColumn([
                'helper_title',
                'helper_description',
                'helper_list',
            ]);
        });
    }
};
