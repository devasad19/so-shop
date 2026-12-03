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
    Schema::create('supplier_payment_allocations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('supplier_payment_id')
            ->constrained('supplier_payments')
            ->cascadeOnDelete();

        $table->foreignId('shop_purchase_id')
            ->constrained('shop_purchases')
            ->restrictOnDelete();

        $table->decimal('amount', 15, 2);

        $table->timestamps();

        $table->index('shop_purchase_id');
    });
}

public function down(): void
{
    Schema::dropIfExists('supplier_payment_allocations');
}
};
