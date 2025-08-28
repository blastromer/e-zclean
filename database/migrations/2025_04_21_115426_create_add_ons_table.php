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
        Schema::create('add_ons', function (Blueprint $table) {
            $table->id();
            $table->string('add_on_name')->nullable();
            $table->text('add_on_description')->nullable();
            $table->decimal('bedroom_1_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_1_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_2_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_2_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_3_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_3_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_4_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_4_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_5_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_5_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_6_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_6_price', $precision = 11, $scale = 2)->nullable();
            $table->decimal('bedroom_7_hours', $precision = 11, $scale = 1)->nullable();
            $table->decimal('bedroom_7_price', $precision = 11, $scale = 2)->nullable();
            $table->integer('position')->nullable();
            $table->string('add_on_icon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_ons');
    }
};
