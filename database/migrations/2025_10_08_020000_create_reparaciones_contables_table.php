<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reparaciones_contables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_id');
            $table->string('tecnico')->nullable();
            $table->string('repuesto_usado')->nullable();
            $table->decimal('costo_repuesto', 12, 2);
            $table->date('fecha_reparacion')->nullable();
            $table->decimal('ingresos_ticket', 12, 2)->nullable();
            $table->string('estado')->default('pendiente');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reparaciones_contables');
    }
};
