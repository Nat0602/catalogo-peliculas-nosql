<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Pelicula extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'peliculas';

    protected $fillable = [
        'titulo',
        'director',
        'genero',
        'anio',
        'duracion',
        'clasificacion',
        'sinopsis',
        'calificacion'
    ];
}
