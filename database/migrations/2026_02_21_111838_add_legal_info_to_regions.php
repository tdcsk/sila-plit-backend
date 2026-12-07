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
            $table->string('legal_inn')->nullable()->after('legal_name');
            $table->string('legal_ogrn')->nullable()->after('legal_inn');
            $table->string('legal_address')->nullable()->after('legal_ogrn');
            $table->json('helper_list')->nullable()->after('helper_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            $table->dropColumn([
                'legal_inn',
                'legal_ogrn',
                'legal_address',
                'helper_list',
            ]);
        });
    }
};
