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
        Schema::create('postal_codes', function (Blueprint $table) {
            $table->id('postal_code_id');
            $table->unsignedBigInteger('city_id');
            $table->string('postal_code', 10);
            $table->string('settlement_name', 100)->nullable();
            $table->timestamps();

            $table->foreign('city_id')->references('city_id')
                ->on('cities')->onUpdate('cascade')->onDelete('restrict');

            $table->unique(['postal_code', 'city_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('postal_codes', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
        });        
        Schema::dropIfExists('postal_codes');
    }
};
