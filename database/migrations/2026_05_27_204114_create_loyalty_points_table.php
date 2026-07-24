<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('loyalty_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('points')->default(0);
            $table->string('reason');
            $table->foreignId('rental_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->integer('total_points')->default(0);
            $table->enum('loyalty_level', ['bronze','silver','gold','platinum'])->default('bronze');
        });
    }
    public function down(): void {
        Schema::dropIfExists('loyalty_points');
        Schema::table('users', function ($table) {
            $table->dropColumn(['total_points','loyalty_level']);
        });
    }
};