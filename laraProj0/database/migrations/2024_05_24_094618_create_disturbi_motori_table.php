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
        Schema::create('disturbi_motori', function (Blueprint $table) {
            $table->bigIncrements('cod_disturbo_motorio')->unsigned()->index();
            $table->string('nome', 60);
            $table->string('descrizione', 100);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disturbi_motori');
    }
};
