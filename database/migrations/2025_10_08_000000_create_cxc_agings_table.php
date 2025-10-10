<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCxcAgingsTable extends Migration
{
    public function up()
    {
        Schema::create('cxc_agings', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->string('ticket');
            $table->decimal('saldo', 15, 2)->default(0);
            $table->date('fecha');
            $table->string('area')->nullable();
            $table->string('responsable')->nullable();
            $table->string('estado')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cxc_agings');
    }
}
