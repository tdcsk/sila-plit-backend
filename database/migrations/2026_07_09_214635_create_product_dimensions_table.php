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
        Schema::create('product_dimensions', function (Blueprint $t) {
            $t->id();

            $t->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Длина
            $t->decimal('length_from', 10, 3)->nullable();
            $t->decimal('length_to', 10, 3)->nullable();
            $t->foreignId('length_unit_id')->nullable()
                ->constrained('units')->nullOnDelete();

            // Ширина
            $t->decimal('width_from', 10, 3)->nullable();
            $t->decimal('width_to', 10, 3)->nullable();
            $t->foreignId('width_unit_id')->nullable()
                ->constrained('units')->nullOnDelete();

            // Толщина
            $t->decimal('depth_from', 10, 3)->nullable();
            $t->decimal('depth_to', 10, 3)->nullable();
            $t->foreignId('depth_unit_id')->nullable()
                ->constrained('units')->nullOnDelete();

            $t->timestamps();

            $t->unique('product_id');

            $t->index(['length_from', 'length_to']);
            $t->index(['width_from', 'width_to']);
            $t->index(['depth_from', 'depth_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_dimensions');
    }
};
