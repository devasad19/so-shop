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
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();

        $table->foreignId('business_id')
            ->constrained('businesses')
            ->cascadeOnDelete();

        $table->foreignId('expense_category_id')
            ->constrained('expense_categories')
            ->restrictOnDelete();

        $table->string('title');
        $table->decimal('amount', 15, 2);

        $table->date('expense_date');

        $table->string('payment_method', 30)->default('cash');

        $table->string('reference')->nullable();
        $table->text('note')->nullable();

        $table->foreignId('created_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->timestamps();

        $table->index(['business_id', 'expense_date']);
        $table->index(['business_id', 'expense_category_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('expenses');
}
};
