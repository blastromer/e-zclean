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
        Schema::create('zip_codes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('area');
            $table->string('state')->nullable();
            $table->string('county')->nullable();
            $table->integer('zip_code')->nullable();
            $table->string('type')->nullable();
            $table->string('decommissioned')->nullable();
            $table->string('primary_city')->nullable();
            $table->text('acceptable_cities')->nullable();
            $table->text('unacceptable_cities')->nullable();
            $table->string('timezone')->nullable();
            $table->text('area_codes')->nullable();
            $table->string('world_region')->nullable();
            $table->string('country')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->integer('irs_estimated_population')->nullable();
            $table->timestamps();

            $table->foreign('area')
            ->references('id')
            ->on('areas')
            ->onDelete('no action')
            ->onUpdate('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zip_codes');
    }
};
