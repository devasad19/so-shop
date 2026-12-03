
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_purchases', function (Blueprint $table) {
            $table->decimal('paid_amount', 12, 2)->default(0)->after('total_amount');
            $table->decimal('due_amount', 12, 2)->default(0)->after('paid_amount');
            $table->string('payment_status', 20)->default('paid')->after('due_amount');
        });

        // পুরোনো Purchase-গুলোকে সম্পূর্ণ পরিশোধিত হিসেবে গণ্য করা হচ্ছে।
        DB::table('shop_purchases')->update([
            'paid_amount' => DB::raw('total_amount'),
            'due_amount' => 0,
            'payment_status' => 'paid',
        ]);
    }

    public function down(): void
    {
        Schema::table('shop_purchases', function (Blueprint $table) {
            $table->dropColumn([
                'paid_amount',
                'due_amount',
                'payment_status',
            ]);
        });
    }
};
