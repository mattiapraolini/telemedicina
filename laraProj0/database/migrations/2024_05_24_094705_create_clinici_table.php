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
        Schema::create('clinici', function (Blueprint $table) {
            $table->bigIncrements('cod_clinico');
            $table->bigInteger('id_utente')->unsigned()->index();
            $table->foreign('id_utente')->references('id')->on('users')->onDelete('cascade');
            $table->string('specializzazione',30);
            $table->string('ruolo',20);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinici');
    }
};
