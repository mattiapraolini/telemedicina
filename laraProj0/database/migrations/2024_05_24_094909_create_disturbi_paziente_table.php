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
        Schema::create('disturbi_paziente', function (Blueprint $table) {
            $table->bigIncrements('cod_disturbo_paziente')->unsigned();
            $table->bigInteger('cod_paziente')->unsigned()->index();
            $table->bigInteger('cod_disturbo_motorio')->unsigned()->index();
            $table->foreign('cod_paziente')->references('cod_paziente')->on('pazienti')->onDelete('cascade');
            $table->foreign('cod_disturbo_motorio')->references('cod_disturbo_motorio')->on('disturbi_motori')->onDelete('cascade');
            $table->unique(['cod_paziente', 'cod_disturbo_motorio']);
        });  
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disturbi_paziente');
    }
};
