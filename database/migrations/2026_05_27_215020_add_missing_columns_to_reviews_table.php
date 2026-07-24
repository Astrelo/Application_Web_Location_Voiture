<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'car_id')) {
                $table->foreignId('car_id')->after('user_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('reviews', 'approved')) {
                $table->boolean('approved')->default(false)->after('comment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['car_id']);
            $table->dropColumn(['car_id', 'approved']);
        });
    }
};