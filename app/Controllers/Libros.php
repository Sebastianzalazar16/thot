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
    $historialModel = new \App\Models\HistorialCambiosModel();

    $datoslibro = [
    'titulo' => $this->request->getPost('titulo'),
    'autor' => $this->request->getPost('autor'),
    'editorial' => $this->request->getPost('editorial'),
    'anio' => $this->request->getPost('anio'),
    'isbn' => $this->request->getPost('isbn')
];

    // Generamos el hash de integridad
    $hash = hash('sha256',
    $datoslibro['titulo'] .
    $datoslibro['autor'] .
    $datoslibro['editorial'] .
    $datoslibro['anio'] .
    $datoslibro['isbn']
);

$datoslibro['hash_integridad'] = $hash;

$db = \Config\Database::connect();
$db->transStart();

$result = $libroModel->insert($datoslibro);

if ($result === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al guardar el libro.');
}

$idLibro = $libroModel->getInsertID();

$snapshot = $datoslibro;

//registro de creacion de libro en historial de cambios
$resultHistorial = $historialModel->insert([
    'usuario_id' => session()->get('id_usuario'),
    'libro_id' => $idLibro,
    'accion' => 'INSERT',
    'datos_anteriores' => null,
    'datos_nuevos' => json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    'hash_anterior' => null,
    'hash_nuevo' => $hash
]);

if ($resultHistorial === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al registrar el historial de cambios.');
}

$db->transCommit();

return redirect()->to(site_url('libros'))->with('success', 'Libro guardado correctamente.');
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
    $historialModel = new \App\Models\HistorialCambiosModel();

    //buscar el libro existente
    $libro = $libroModel->find($id);

    if (!$libro) {
        return redirect()->to('/libros')->with('error', 'Libro no encontrado.');
    }

$datosAnteriores = [
    'titulo' => $libro['titulo'],
    'autor' => $libro['autor'],
    'editorial' => $libro['editorial'],
    'anio' => $libro['anio'],
    'isbn' => $libro['isbn']
];

$datosNuevos = [
    'titulo' => $this->request->getPost('titulo'),
    'autor' => $this->request->getPost('autor'),
    'editorial' => $this->request->getPost('editorial'),
    'anio' => $this->request->getPost('anio') ?: null,
    'isbn' => $this->request->getPost('isbn')
];
// Generamos el hash de integridad para los datos nuevos
$hashAnterior = $libro['hash_integridad'];

$hashNuevo = hash('sha256',
    $datosNuevos['titulo'] .
    $datosNuevos['autor'] .
    $datosNuevos['editorial'] .
    $datosNuevos['anio'] .
    $datosNuevos['isbn']
);

$datosNuevos['hash_integridad'] = $hashNuevo;

$db = \Config\Database::connect();
$db->transStart();

//actualizacion del registro del libro
$resultado = $libroModel->update($id, $datosNuevos);

if ($resultado === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al actualizar el libro.');
}

$resultadoHistorial = $historialModel->insert([
    'usuario_id' => session()->get('id_usuario'),
    'libro_id' => $id,
    'accion' => 'UPDATE',
    'datos_anteriores' => json_encode($datosAnteriores, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    'datos_nuevos' => json_encode($datosNuevos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    'hash_anterior' => $hashAnterior,
    'hash_nuevo' => $hashNuevo
]);

if ($resultadoHistorial === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al registrar el historial de cambios.');
}

$db->transCommit();
    
    return redirect()->to(site_url('libros'))->with('success', 'Libro actualizado correctamente.');
}

public function eliminar($id)
{
    $libroModel = new LibroModel();
    $historialModel = new \App\Models\HistorialCambiosModel();
    //busqueda del libro a eliminar
    $libro = $libroModel->find($id);

    if (!$libro) {
        return redirect()->to(site_url('libros'))->with('error', 'Libro no encontrado.');
    }

$datosAnteriores = [
    'titulo' => $libro['titulo'],
    'autor' => $libro['autor'],
    'editorial' => $libro['editorial'],
    'anio' => $libro['anio'],
    'isbn' => $libro['isbn']
];

$db = \Config\Database::connect();
$db->transStart();

$resultado = $libroModel->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);

if ($resultado === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al eliminar el libro.');
}

$resultadoHistorial = $historialModel->insert([
    'usuario_id' => session()->get('id_usuario'),
    'libro_id' => $id,
    'accion' => 'SOFT_DELETE',
    'datos_anteriores' => json_encode($datosAnteriores, JSON_UNESCAPED_UNICODE),
    'datos_nuevos' => null,
    'hash_anterior' => $libro['hash_integridad'],
    'hash_nuevo' => null
]);

if ($resultadoHistorial === false) {
    $db->transRollback();
    return redirect()->back()->withInput()->with('error', 'Error al registrar el historial de cambios.');
}

$db->transCommit();

    return redirect()->to(site_url('libros'))->with('success', 'Libro eliminado correctamente.');
}

public function eliminados()
{
    $libroModel = new LibroModel();

    // Busqueda de libros que tienen fecha de eliminación.
    $datos['libros'] = $libroModel
        ->where('deleted_at IS NOT NULL')
        ->findAll();

    return view('libros/eliminados', $datos);
}

public function restaurar($id)
{
    $libroModel = new LibroModel();
    $historialModel = new \App\Models\HistorialCambiosModel();

    // Buscamos el libro y comprobamos que esté eliminado.
    $libro = $libroModel->find($id);

    if (!$libro || $libro['deleted_at'] === null) {
        return redirect()->to(site_url('libros/eliminados'))
            ->with('error', 'Libro eliminado no encontrado.');
    }

    // Guardamos los datos del libro para registrar la recuperación.
    $snapshot = [
        'titulo' => $libro['titulo'],
        'autor' => $libro['autor'],
        'editorial' => $libro['editorial'],
        'anio' => $libro['anio'],
        'isbn' => $libro['isbn']
    ];

    $db = \Config\Database::connect();
    $db->transBegin();

    // La recuperación consiste en quitar la fecha de eliminación.
    $resultado = $libroModel->update($id, [
        'deleted_at' => null
    ]);

    if ($resultado === false) {
        $db->transRollback();

        return redirect()->back()
            ->with('error', 'No se pudo recuperar el libro.');
    }

    // Registramos la recuperación en el historial.
    $resultadoHistorial = $historialModel->insert([
        'usuario_id' => session()->get('id_usuario'),
        'libro_id' => $id,
        'accion' => 'RESTORE',
        'datos_anteriores' => null,
        'datos_nuevos' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
        'hash_anterior' => null,
        'hash_nuevo' => $libro['hash_integridad']
    ]);

    if ($resultadoHistorial === false) {
        $db->transRollback();

        return redirect()->back()
            ->with('error', 'No se pudo registrar la recuperación.');
    }

    $db->transCommit();

    return redirect()->to(site_url('libros/eliminados'))
        ->with('success', 'Libro recuperado correctamente.');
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

