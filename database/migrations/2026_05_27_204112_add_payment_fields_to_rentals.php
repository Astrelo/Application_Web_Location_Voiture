<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('stripe_payment_intent_id')->nullable();
            $table->string('stripe_refund_id')->nullable();
            $table->enum('payment_status', ['unpaid','paid','refunded','partial_refund'])->default('unpaid');
            $table->decimal('deposit_amount', 8, 2)->default(0);
            $table->enum('deposit_status', ['pending','held','released'])->default('pending');
            $table->string('promo_code')->nullable();
            $table->decimal('discount_amount', 8, 2)->default(0);
            $table->string('insurance_type')->nullable(); // basic/standard/premium
            $table->boolean('with_driver')->default(false);
            $table->decimal('insurance_price', 8, 2)->default(0);
            $table->decimal('driver_price', 8, 2)->default(0);
        });
    }
    public function down(): void {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['stripe_payment_intent_id','stripe_refund_id','payment_status',
                'deposit_amount','deposit_status','promo_code','discount_amount',
                'insurance_type','with_driver','insurance_price','driver_price']);
        });
    }
};