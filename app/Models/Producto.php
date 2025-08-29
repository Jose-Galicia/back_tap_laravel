<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    // Define la conexión y la colección
    protected $connection = 'mongodb';
    protected $collection = 'productos';

    // Define los campos que se pueden asignar
    protected $fillable = [
        'codigo',
        'nombre',
        'marca',
        'precio',
        'fecha_creacion'
    ];
}