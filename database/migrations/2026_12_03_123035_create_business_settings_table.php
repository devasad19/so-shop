
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('setting_key', 100);
            $table->longText('setting_value')->nullable();

            $table->timestamps();

            $table->unique(['business_id', 'setting_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_settings');
    }
};
