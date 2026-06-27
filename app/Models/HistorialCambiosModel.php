<?php

namespace App\Models;

use CodeIgniter\Model;

class HistorialCambiosModel extends Model
{
    protected $table = 'historial_cambios';

    protected $primaryKey = 'id';

    protected $allowedFields = [
    'usuario_id',
    'modulo',
    'registro_id',
    'accion',
    'fecha_hora',
    'hash_anterior',
    'hash_nuevo'
];
    protected $returnType = 'array';
}