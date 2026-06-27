<?php

namespace App\Controllers;

use App\Models\HistorialCambiosModel;

class Historial extends BaseController
{
    public function index()
    {
        $historialModel = new HistorialCambiosModel();

        $datos['historial'] = $historialModel
            ->orderBy('fecha_hora', 'DESC')
            ->findAll();

        return view('historial/index', $datos);
    }
}