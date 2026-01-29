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
        Schema::create('pet', function (Blueprint $table) {
            $table->id('id_pet');
            $table->string('nome', 50);
            $table->string('especie', 30)->nullable();
            $table->string('raca', 50)->nullable();
            $table->enum('sexo', ['M', 'F'])->nullable();
            $table->date('data_nascimento')->nullable();

            $table->unsignedBigInteger('id_tutor');
            $table->foreign('id_tutor')
                ->references('id_tutor')
                ->on('tutor')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet');
    }
};
