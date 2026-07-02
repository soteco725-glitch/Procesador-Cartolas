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
        try {

            // OBTENER DATOS FORMULARIO
            $user = trim($this->request->getPost('username'));
            $pass = trim($this->request->getPost('password'));

            log_message('error', 'USERNAME RECIBIDO: ' . $user);

            // VALIDAR CAMPOS VACIOS
            if(empty($user) || empty($pass)){

                log_message('error', 'LOGIN CAMPOS VACIOS');

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Debe ingresar usuario y contraseña'
                    );
            }

            // GENERAR MD5
            $password_md5 = md5($pass);

            log_message('error', 'PASSWORD MD5: ' . $password_md5);

            // MODELO
            $usuarioModel = new UsuarioModel();

            // BUSCAR USUARIO
            $usuario = $usuarioModel->login($user);

            log_message('error', 'USUARIO BD: ' . print_r($usuario, true));

            // VALIDAR SI EXISTE
            if(empty($usuario)){

                log_message('error', 'USUARIO NO ENCONTRADO');

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Usuario no encontrado'
                    );
            }

            // DATOS USUARIO
            $login      = trim($usuario['login']);
            $password   = trim($usuario['password']);
            $id_usuario = $usuario['id'];
            $perfil_id  = $usuario['perfil_id'];

            log_message('error', 'LOGIN BD: ' . $login);
            log_message('error', 'PASSWORD BD: ' . $password);

            // VALIDAR LOGIN
            if($login !== $user){

                log_message('error', 'LOGIN NO COINCIDE');

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Login incorrecto'
                    );
            }

            // VALIDAR PASSWORD
            if($password !== $password_md5){

                log_message('error', 'PASSWORD NO COINCIDE');

                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Contraseña incorrecta'
                    );
            }

            // CREAR SESION
            session()->set([

                'id_usuario' => $id_usuario,
                'login'      => $login,
                'perfil_id'  => $perfil_id,
                'logueado'   => true

            ]);

            log_message('error', 'LOGIN EXITOSO');

            return redirect()->to(
                base_url('dashboard')
            );

        } catch (\Throwable $e) {

            log_message('error', 'ERROR LOGIN GENERAL: ' . $e->getMessage());

            log_message('error', 'TRACE: ' . $e->getTraceAsString());

            die($e->getMessage());
        }
    }

    public function salir()
    {
        session()->destroy();

        return redirect()->to(
            base_url()
        );
    }

    public function dashboard($content = null)
    {

        if (!session()->get('logueado')) {
            return redirect()->to(base_url());
        }

        /*$menuModel = new MenuModel();

        $menus = $menuModel->obtenerMenusPadres(
            session('perfil_id')
        );

        foreach($menus as $key => $menu){

            $menus[$key]['hijos'] = $menuModel->obtenerMenusHijos(
                $menu['id']
            );
        }*/
        //var_dump($menus);
        if(!empty($content)){
             $data['content'] = $content;
        }

        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        return view('dashboard', $data);
    }

    public function get_menu_by_perfil(){

        $menuModel = new MenuModel();

        $menus = $menuModel->obtenerMenusPadres(
            session('perfil_id')
        );

        foreach($menus as $key => $menu){

            $menus[$key]['hijos'] = $menuModel->obtenerMenusHijos(
                $menu['id']
            );
        }
        
        return $menus;
    }
}