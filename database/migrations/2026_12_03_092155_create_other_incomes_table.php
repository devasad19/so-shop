<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('other_incomes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('category')->nullable();

            $table->decimal('amount', 15, 2);

            $table->date('income_date');

            $table->string('payment_method')->default('cash');

            $table->string('reference')->nullable();
            $table->text('note')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['business_id', 'income_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('other_incomes');
    }
};