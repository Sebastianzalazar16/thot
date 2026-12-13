<?php

namespace App\Models;

use CodeIgniter\Model;

class HistorialCambiosModel extends Model
{
    protected $table = 'historial_cambios';
    protected $primaryKey = 'id';

    protected $allowedFields = [
    'usuario_id',
    'libro_id',
    'accion',
    'datos_anteriores',
    'datos_nuevos',
    'hash_anterior',
    'hash_nuevo'
];
    protected $returnType = 'array';
}