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
        Schema::create('operazioni', function (Blueprint $table) {
            $table->bigIncrements('cod_operazione')->unsigned();
            $table->bigInteger('cod_clinico')->unsigned()->index();
            $table->bigInteger('cod_paziente')->unsigned()->index();
            $table->string('desc_operazione', 5000);
            $table->boolean('isActionOfClinico');
            $table->datetime('timestamp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('operazioni');
    }
};
