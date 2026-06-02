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
        Schema::create('manutencaos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('codigo');

            $table->foreign('codigo')
            ->references('codigo')
            ->on('equipamentos')
            ->cascadeOnDelete();

            $table->string('tipo');
            $table->date('data_manutencao');
            $table->date('data_preventiva');
            $table->string('localizacao');
            $table->string('status_operacional');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manutencaos');
    }
};
