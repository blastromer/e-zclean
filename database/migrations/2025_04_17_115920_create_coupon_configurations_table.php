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
        Schema::create('coupon_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_master_code')->nullable();
            $table->decimal('coupon_value', $precision = 11, $scale = 2)->nullable();
            $table->integer('number_of_coupons_generated')->nullable();
            $table->integer('number_of_coupons_availed')->nullable();
            $table->integer('number_of_coupons_remaining')->nullable();
            $table->unsignedBigInteger('service_type')->nullable();
            $table->string('service_type_name')->nullable();
            $table->text('number_of_bedrooms_covered')->nullable();
            $table->text('code_type')->nullable();
            $table->string('usage_frequency')->nullable();
            $table->string('is_post_renovation')->nullable();
            $table->string('is_bundle')->nullable();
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
        Schema::dropIfExists('coupon_configurations');
    }
};
