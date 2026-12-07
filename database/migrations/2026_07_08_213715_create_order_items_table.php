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
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();
            $t->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();
            $t->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->nullOnDelete();
            $t->string('product_h1');
            $t->string('product_sku');
            $t->string('unit_name')->nullable();
            $t->decimal('unit_price', 12, 2)->nullable();
            $t->unsignedInteger('quantity');
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->boolean('is_on_request')->default(false);
            $t->timestamps();

            $t->index('order_id');
            $t->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
