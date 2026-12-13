<?php

namespace App\Controllers;

use App\Models\LibroModel;
use App\Models\HistorialCambiosModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $libroModel = new LibroModel();
        $historialModel = new HistorialCambiosModel();

        $datos = [
            'total_libros' => $libroModel->countAllResults(),
            'libros_activos' => $libroModel->where('deleted_at', null)->countAllResults(),
            'libros_eliminados' => $libroModel->where('deleted_at IS NOT NULL')->countAllResults(),
            'total_cambios' => $historialModel->countAllResults(),

            //recupando los ultimos 5 cambios realizados
            'ultimoscambios' => $historialModel->orderBy('fecha_hora', 'DESC')->findAll(5)

        ];

        return view('dashboard/index', $datos);
    }
}
   