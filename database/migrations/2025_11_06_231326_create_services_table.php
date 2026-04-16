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
        Schema::create('services', function (Blueprint $table) {
            $table->id('service_id');
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('worker_id');
            $table->text('description')->nullable();
            $table->datetime('request_date')->useCurrent();
            $table->datetime('scheduled_date')->nullable();
            $table->dateTime('finished_date')->nullable();
            $table->enum('status', ['pendiente', 'realizando', 'completado', 'cancelado'])->default('pendiente');
            $table->unsignedBigInteger('address_id')->nullable();
            $table->tinyInteger('client_rating')->nullable()->checkBetween(1, 5);
            $table->tinyInteger('worker_rating')->nullable()->checkBetween(1, 5);
            $table->timestamps();

            $table->foreign('service_type_id')->references('service_type_id')
                ->on('service_types')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('worker_id')->references('user_id')
                ->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('client_id')->references('user_id')
                ->on('users')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('address_id')->references('address_id')
                ->on('addresses')->onUpdate('cascade')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['service_type_id']);
            $table->dropForeign(['worker_id']);
            $table->dropForeign(['client_id']);
            $table->dropForeign(['address_id']);
        });

        Schema::dropIfExists('services');
    }
};
