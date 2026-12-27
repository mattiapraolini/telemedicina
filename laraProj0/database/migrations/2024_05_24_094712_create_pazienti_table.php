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
        Schema::create('pazienti', function (Blueprint $table) {
            $table->bigIncrements('cod_paziente')->unsigned()->index();
            $table->unsignedBigInteger('id_utente')->unsigned()->index();
            $table->unsignedBigInteger('cod_clinico')->unsigned()->index();
            $table->foreign('cod_clinico')->references('cod_clinico')->on('clinici')->onDelete('cascade');;
            $table->foreign('id_utente')->references('id')->on('users')->onDelete('cascade');
            $table->string('genere', 20);
            $table->boolean('nuovaTerapia');
            $table->string('indirizzo', 50);
            $table->string('telefono', 15);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pazienti');
    }
};
