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
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('phone');
            $t->text('comment')->nullable();
            $t->foreignId('region_id')
                ->constrained('regions')
                ->restrictOnDelete();
            $t->decimal('total_amount', 12, 2)->default(0);
            $t->boolean('has_on_request')->default(false);
            $t->boolean('is_send_telegram')->default(false);
            $t->boolean('is_send_email')->default(false);
            $t->json('meta')->nullable();
            $t->timestamps();

            $t->index('created_at');
            $t->index(['region_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
