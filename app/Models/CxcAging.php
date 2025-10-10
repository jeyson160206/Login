<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CxcAging extends Model
{
    use HasFactory;

    protected $table = 'cxc_agings';

    protected $fillable = [
        'cliente', 'ticket', 'saldo', 'fecha', 'area', 'responsable', 'estado'
    ];

    protected $casts = [
        'saldo' => 'decimal:2',
        'fecha' => 'date',
    ];
}