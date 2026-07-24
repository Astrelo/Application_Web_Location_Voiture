<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('photo')->nullable();
            $table->decimal('rate_per_day', 8, 2)->default(100);
            $table->decimal('rating', 3, 2)->default(5.0);
            $table->boolean('available')->default(true);
            $table->timestamps();
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->onDelete('set null');
        });
    }
    public function down(): void {
        Schema::table('rentals', function ($t) { $t->dropColumn('driver_id'); });
        Schema::dropIfExists('drivers');
    }
};