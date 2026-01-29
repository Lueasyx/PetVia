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
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tutor_id');
            $table->unsignedBigInteger('pet_id');
            $table->unsignedBigInteger('servico_id');

            $table->date('data');
            $table->time('hora');

            $table->timestamps();

            // FKs
            $table->foreign('tutor_id')
                ->references('id_tutor')
                ->on('tutor')
                ->onDelete('cascade');

            $table->foreign('pet_id')
                ->references('id_pet')
                ->on('pet')
                ->onDelete('cascade');

            $table->foreign('servico_id')
                ->references('id_servico')
                ->on('servico')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
