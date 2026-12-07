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
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('checksum')->nullable();
            $table->string('status')->default('draft');
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('imported_items')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('import_started_at')->nullable();
            $table->timestamp('import_finished_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('checksum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_lists');
    }
};
