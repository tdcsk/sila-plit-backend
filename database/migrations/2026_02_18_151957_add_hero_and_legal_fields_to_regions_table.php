<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->string('hero_title')->after('name')->nullable();
            $table->text('hero_description')->after('hero_title')->nullable();

            $table->string('legal_name')->after('hero_description')->nullable();
            $table->unsignedSmallInteger('legal_from_year')->after('legal_name')->nullable();
            $table->unsignedSmallInteger('legal_to_year')->after('legal_from_year')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title',
                'hero_description',
                'legal_name',
                'legal_from_year',
                'legal_to_year',
            ]);
        });
    }
};
