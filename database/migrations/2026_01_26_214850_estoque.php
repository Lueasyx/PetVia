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
        Schema::create('estoque', function (Blueprint $table) {
            $table->id('id_estoque');
            $table->unsignedBigInteger('id_produto');
            $table->integer('quantidade');
            $table->integer('quantidade_minima')->default(0);

            $table->foreign('id_produto')
                ->references('id_produto')
                ->on('produto')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoque');
    }
};
