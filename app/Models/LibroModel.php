<?php

namespace App\Models;

use CodeIgniter\Model;

class LibroModel extends Model
{
    protected $table = 'libros';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'titulo',
        'autor',
        'editorial',
        'anio',
        'isbn',
        'hash_integridad',
        'deleted_at'
    ];

    protected $returnType = 'array';
}