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
        Schema::create('messaggi', function (Blueprint $table) {
            $table->bigIncrements('cod_messaggio')->unsigned();
            $table->bigInteger('cod_clinico')->unsigned()->index();
            $table->bigInteger('cod_paziente')->unsigned()->index();
            $table->foreign('cod_clinico')->references('cod_clinico')->on('clinici');
            $table->foreign('cod_paziente')->references('cod_paziente')->on('pazienti');
            $table->string('oggetto',200);
            $table->string('corpo', 5000);
            $table->boolean('letta');
            $table->boolean('mittente_clinico');
            $table->bigInteger('cod_risposta_messaggio')->unsigned();
            $table->datetime('orario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messaggi');
    }
};
