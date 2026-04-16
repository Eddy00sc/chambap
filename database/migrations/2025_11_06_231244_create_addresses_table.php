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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id('address_id');
            $table->enum('entity_type', ['user', 'company', 'foreign'])->default('user');
            $table->string('address_type', 50)->nullable();
            $table->unsignedBigInteger('postal_code_id');
            $table->string('street_name', 255);
            $table->string('ext_number', 20);
            $table->string('int_number', 20)->nullable();
            $table->string('phone_number', 20);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('postal_code_id')->references('postal_code_id')
                ->on('postal_codes')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('addresses', function (Blueprint $table) {
            $table->dropForeign(['postal_code_id']);
        });        
        Schema::dropIfExists('addresses');
    }
};
