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
        Schema::create('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->string('name', 100);
            $table->text('doc_link');
            $table->timestamps();

            $table->primary(['user_id', 'name']);
            $table->foreign('user_id')->references('user_id')
                ->on('users')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });        
        Schema::dropIfExists('documents');
    }
};
