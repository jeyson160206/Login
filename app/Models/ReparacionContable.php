<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReparacionContable extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reparaciones_contables';

    protected $fillable = [
        'ticket_id',
        'tecnico',
        'repuesto_usado',
        'costo_repuesto',
        'fecha_reparacion',
        'ingresos_ticket',
        'estado',
    ];

    protected $casts = [
        'fecha_reparacion' => 'date',
        'costo_repuesto' => 'decimal:2',
        'ingresos_ticket' => 'decimal:2',
    ];

    protected $appends = ['margen'];

    public function getMargenAttribute(): float
    {
        $ingresos = (float) ($this->ingresos_ticket ?? 0);
        $costo = (float) ($this->costo_repuesto ?? 0);
        return $ingresos - $costo;
    }
}
