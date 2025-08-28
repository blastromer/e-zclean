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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coupon_configuration')->nullable();
            $table->string('coupon_code')->nullable();
            $table->string('coupon_master_code')->nullable();
            $table->string('service_type')->nullable();
            $table->decimal('coupon_value', $precision = 11, $scale = 2)->nullable();
            $table->decimal('coupon_value_remaining', $precision = 11, $scale = 2)->nullable();
            $table->string('is_redeemed')->nullable();
            $table->text('date_redeemed')->nullable();
            $table->timestamps();
            
            $table->foreign('coupon_configuration')
            ->references('id')
            ->on('coupon_configurations')
            ->onDelete('no action')
            ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
