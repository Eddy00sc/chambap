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
        Schema::create('payments', function (Blueprint $table) {
            $table->id('payment_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->decimal('amount', 10, 2);
            $table->dateTime('pay_date')->useCurrent();
            $table->enum('status', ['pendiente', 'pagado', 'reembolsado'])->default('pendiente');
            $table->string('transaction_reference', 100);
            $table->timestamps();

            $table->foreign('service_id')->references('service_id')
                ->on('services')->onUpdate('cascade')->onDelete('restrict');            
            $table->foreign('payment_method_id')->references('payment_method_id')
                ->on('payment_methods')->onUpdate('cascade')->onDelete('restrict');            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropForeign(['payment_method_id']);
        });        
        Schema::dropIfExists('payments');
    }
};
