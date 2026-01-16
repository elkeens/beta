<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'marca',
        'modelo',
        'costo',
        'capacidad',
        'tipo',
        'stock',
        'fecha_cotizacion',
        'referencia',
        'estado',
    ];
}
