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
        Schema::create('terapie', function (Blueprint $table) {
            $table->bigIncrements('cod_terapia')->unsigned();
            $table->bigInteger('cod_strumento')->unsigned()->index();
            $table->bigInteger('cod_paziente')->unsigned()->index();
            $table->string('nota');
            $table->boolean('isLast');
            $table->foreign('cod_strumento')->references('cod_strumento')->on('strumenti_terapeutici')->onDelete('cascade');
            $table->foreign('cod_paziente')->references('cod_paziente')->on('pazienti')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('terapie');
    }
};
