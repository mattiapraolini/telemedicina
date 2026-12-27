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
        Schema::create('strumenti_terapeutici', function (Blueprint $table) {
            $table->bigIncrements('cod_strumento')->unsigned()->index();
            $table->string('nome', 50);
            $table->string('descrizione');
            $table->string('tipo', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strumenti_terapeutici');
    }
};
