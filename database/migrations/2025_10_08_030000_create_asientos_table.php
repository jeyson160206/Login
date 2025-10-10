<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('asientos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo_evento', ['pago','venta','consumo','recepcion','devolucion','cochera']);
            $table->date('fecha');
            $table->string('cuenta')->nullable();
            $table->string('centro_costo')->nullable();
            $table->string('referencia')->nullable();
            $table->decimal('monto', 14, 2);
            $table->string('moneda', 10)->default('PEN');
            $table->decimal('tasa', 10, 4)->nullable();
            $table->string('estado', 50)->default('pendiente');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asientos');
    }
};
