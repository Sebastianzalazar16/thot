<?php

namespace App\Controllers;

use App\Models\LibroModel;

class Libros extends BaseController
{
public function index()
    {
        $libroModel = new LibroModel();

         $libros = $libroModel
        ->where('deleted_at', null)
        ->findAll();

foreach ($libros as &$libro) {

    $hashCalculado = hash(
        'sha256',
        $libro['titulo'] .
        $libro['autor'] .
        $libro['editorial'] .
        $libro['anio'] .
        $libro['isbn']
    );

$libro['integro'] = ($hashCalculado === $libro['hash_integridad']);
}

$datos['libros'] = $libros;

return view('libros/index', $datos);
    }

public function crear()
    {
    return view('libros/crear');
}

public function guardar()
{
    $libroModel = new LibroModel();

    $titulo = $this->request->getPost('titulo');
    $autor = $this->request->getPost('autor');
    $editorial = $this->request->getPost('editorial');
    $anio = $this->request->getPost('anio');
    $isbn = $this->request->getPost('isbn');

    // Generamos el hash de integridad
    $hash = hash('sha256', $titulo . $autor . $editorial . $anio . $isbn);

   $libroModel->save([
    'titulo' => $titulo,
    'autor' => $autor,
    'editorial' => $editorial,
    'anio' => $anio,
    'isbn' => $isbn,
    'hash_integridad' => $hash
]);

$idLibro = $libroModel->getInsertID();

$this->registrarHistorial(
    $idLibro,
    'INSERT',
    null,
    $hash
);

return redirect()->to('/libros');
}

public function editar($id)
{
    $libroModel = new LibroModel();

    $datos['libro'] = $libroModel->find($id);

    return view('libros/editar', $datos);
}

public function actualizar($id)
{
    $libroModel = new LibroModel();

    $libro = $libroModel->find($id);

    $hashAnterior = $libro['hash_integridad'];

    $titulo = $this->request->getPost('titulo');
    $autor = $this->request->getPost('autor');
    $editorial = $this->request->getPost('editorial');
    $anio = $this->request->getPost('anio');
    $isbn = $this->request->getPost('isbn');

    $hashNuevo = hash('sha256', $titulo . $autor . $editorial . $anio . $isbn);

    $libroModel->update($id, [
        'titulo' => $titulo,
        'autor' => $autor,
        'editorial' => $editorial,
        'anio' => $anio,
        'isbn' => $isbn,
        'hash_integridad' => $hashNuevo
    ]);

    $this->registrarHistorial(
        $id,
        'UPDATE',
        $hashAnterior,
        $hashNuevo
    );

    return redirect()->to('/libros');
}

public function eliminar($id)
{
    $libroModel = new LibroModel();

    $libro = $libroModel->find($id);

    $libroModel->update($id, [
        'deleted_at' => date('Y-m-d H:i:s')
    ]);

    $this->registrarHistorial(
        $id,
        'SOFT DELETE',
        $libro['hash_integridad'],
        null
    );

    return redirect()->to('/libros');
}

private function registrarHistorial($registroId, $accion, $hashAnterior = null, $hashNuevo = null)
{

    $historialModel = new \App\Models\HistorialCambiosModel();

    $historialModel->save([
        'usuario_id'   => session()->get('id_usuario'),
        'modulo'       => 'Libros',
        'registro_id'  => $registroId,
        'accion'       => $accion,
        'hash_anterior'=> $hashAnterior,
        'hash_nuevo'   => $hashNuevo
    ]);
}

}

