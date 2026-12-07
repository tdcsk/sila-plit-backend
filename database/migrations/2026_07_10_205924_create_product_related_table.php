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
        Schema::create('product_related', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $t->foreignId('related_product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $t->unsignedInteger('position')->default(0);
            $t->string('source', 16)->default('auto');
            $t->timestamps();

            $t->unique(['product_id', 'related_product_id']);
            $t->index(['product_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_related');
    }
};
