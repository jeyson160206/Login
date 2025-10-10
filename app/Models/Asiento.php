<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asiento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asientos';

    protected $fillable = [
        'tipo_evento',
        'fecha',
        'cuenta',
        'centro_costo',
        'referencia',
        'monto',
        'moneda',
        'tasa',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2',
        'tasa' => 'decimal:4',
    ];
}
