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
        Schema::create('item_venda', function (Blueprint $table) {
            $table->id('id_item_venda');
            $table->unsignedBigInteger('id_venda');
            $table->unsignedBigInteger('id_produto');
            $table->integer('quantidade');
            $table->decimal('preco_unitario', 10, 2);

            $table->foreign('id_venda')
                ->references('id_venda')
                ->on('venda')
                ->onDelete('cascade');

            $table->foreign('id_produto')
                ->references('id_produto')
                ->on('produto')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_venda');
    }
};
