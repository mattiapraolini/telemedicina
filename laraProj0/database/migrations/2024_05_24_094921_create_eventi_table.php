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
        Schema::create('eventi', function (Blueprint $table) {
            $table->bigIncrements('cod_evento')->unsigned();
            $table->bigInteger('cod_disturbo_paziente')->unsigned()->index();
            $table->foreign('cod_disturbo_paziente')->references('cod_disturbo_paziente')->on('disturbi_paziente')->onDelete('cascade');
            $table->datetime('orario');
            $table->integer('durata');
            $table->integer('intensita');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventi');
    }
};
