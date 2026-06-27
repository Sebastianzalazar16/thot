<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
public function index()
    {
    return view('login/index');
    }

public function validar()
    {
        $usuarioModel = new UsuarioModel();

        $usuario = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');

        $datos = $usuarioModel
                    ->where('usuario', $usuario)
                    ->first();

        if ($datos && $datos['password'] == $password) {

            session()->set([
                 'id_usuario' => $datos['id'],
                 'usuario' => $datos['usuario'],
                  'nombre' => $datos['nombre'],
                  'logueado' => true
        ]);


            return redirect()->to('/libros');
        }

        return redirect()->to('/');
    }


public function logout()
{
    session()->destroy();

    return redirect()->to('/');
}

}