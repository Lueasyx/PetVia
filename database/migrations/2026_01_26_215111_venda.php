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
        Schema::create('venda', function (Blueprint $table) {
            $table->id('id_venda');
            $table->unsignedBigInteger('id_tutor');
            $table->timestamp('data_venda')->useCurrent();
            $table->decimal('valor_total', 10, 2)->nullable();
            $table->enum('forma_pagamento', ['DINHEIRO', 'CARTAO', 'PIX']);

            $table->foreign('id_tutor')
                ->references('id_tutor')
                ->on('tutor')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venda');
    }
};
