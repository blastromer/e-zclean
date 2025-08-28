<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Bedrooms and bathrooms
    public function up(): void
    {
        Schema::create('service_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_type');
            $table->string('service_unit_name')->nullable();
            $table->integer('service_unit_quantity')->nullable();
            $table->decimal('service_unit_cost', $precision = 11, $scale = 2)->nullable();
            $table->string('is_enabled')->nullable();
            $table->timestamps();

            $table->foreign('service_type')
            ->references('id')
            ->on('service_types')
            ->onDelete('no action')
            ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_units');
    }
};
