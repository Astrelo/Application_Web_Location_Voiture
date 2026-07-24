<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->integer('year');
            $table->string('transmission');
            $table->string('fuel');
            $table->integer('seats');
            $table->decimal('price_per_day', 8, 2);
            $table->decimal('deposit', 8, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('available')->default(true);
            $table->integer('horsepower')->nullable();
            $table->string('category')->default('luxury');
            $table->decimal('acceleration', 4, 1)->nullable();
            $table->string('drive_type')->nullable();
            $table->boolean('featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};