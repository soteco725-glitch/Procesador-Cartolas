<?php

namespace App\Controllers;
use App\Models\UsuarioModel;
use App\Models\MenuModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function auth()
    {
        $user = $this->request->getPost('username');

        $pass = $this->request->getPost('password');
        
        $password_md5 = md5($pass);

        $usuarioModel = new UsuarioModel();

        $usuario = $usuarioModel->login($user);

        // VALIDAR SI EXISTE

        if(!empty($usuario)){

            $login       = $usuario['login'];

            $password    = $usuario['password'];           

            $id_usuario  = $usuario['id'];

            $perfil_id = $usuario['perfil_id'];

            // VALIDAR LOGIN Y PASSWORD

            if(
                $login === $user
                &&
                $password === $password_md5
            ){

                // CREAR SESION

                session()->set([

                    'id_usuario' => $id_usuario,

                    'login' => $login,

                    'perfil_id' => $perfil_id,

                    'logueado' => true

                ]);

                return redirect()->to(
                    base_url('dashboard')
                );

            }

        }

        return redirect()
            ->back()
            ->with(
                'error',
                'Usuario o contraseña incorrectos'
            );
    }

    public function salir()
    {
        session()->destroy();

        return redirect()->to(
            base_url()
        );
    }

    

    public function dashboard()
    {
        $menuModel = new MenuModel();

        $menus = $menuModel->obtenerMenus(
            session('perfil_id')
        );

        // RECORRER MENUS

        foreach($menus as $key => $menu){

            // OBTENER HIJOS

            $menus[$key]['hijos'] = $menuModel->obtenerMenusHijos(
                $menu['id']
            );

        }

        $data['menus'] = $menus;

        return view('dashboard', $data);
    }
}