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
       Schema::create('rentals', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('car_id')->constrained();
    $table->date('start_date');
    $table->date('end_date');
    $table->decimal('total_price', 10, 2);
    $table->enum('status', ['pending', 'confirmed', 'active', 'completed', 'cancelled'])->default('pending');
    $table->string('pickup_location')->nullable();
    $table->string('return_location')->nullable();
    $table->text('options')->nullable(); // JSON: GPS, baby seat, insurance
    $table->string('payment_intent_id')->nullable();
    $table->string('invoice_path')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
