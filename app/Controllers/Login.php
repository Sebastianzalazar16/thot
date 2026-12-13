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

        if ($datos && password_verify($password, $datos['password'])) {

            session()->regenerate();   

            session()->set([
                'id_usuario' => $datos['id'],
                'usuario' => $datos['usuario'],
                'nombre' => $datos['nombre'],
                'rol' => $datos['rol'],
                'logueado' => true
            ]);


             return redirect()->to(site_url('dashboard'));
        }

        return redirect()->to('/')->with('error', 'Usuario o contraseña incorrectos');
    }


    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }

}