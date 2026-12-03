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
    Schema::create('supplier_payments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('business_id')
            ->constrained('businesses')
            ->cascadeOnDelete();

        $table->foreignId('supplier_id')
            ->constrained('suppliers')
            ->restrictOnDelete();

        $table->string('receipt_number')->unique();

        $table->decimal('amount', 15, 2);

        $table->string('payment_method', 30);

        $table->text('note')->nullable();

        $table->foreignId('created_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamps();

        $table->index(['business_id', 'supplier_id', 'created_at']);
    });
}

public function down(): void
{
    Schema::dropIfExists('supplier_payments');
}
};
