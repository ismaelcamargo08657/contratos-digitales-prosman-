<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
    Schema::create('satisfaccion_contrato', function (Blueprint $table) {
        $table->id();
        $table->bigInteger('idColaborador');
        $table->string('idCallCenter', 255);
        $table->integer('p1')->comment('Amabilidad');
        $table->string('p2')->comment('Guia de firma');
        $table->string('p3')->comment('Facilidad plataforma');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('satisfaccion_contrato');
    }
};
