<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\PerfilModel;
use App\Models\MenuModel;

class Usuario extends BaseController
{

    public function index()
    {
        $data['contenido'] = 'usuario/index';
         ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        $usuarioModel = new UsuarioModel();
        $data['lista_usuarios'] = $usuarioModel->listaUsuarios();
        return view('dashboard', $data);
    }


    public function nuevo_usuario()
    {
        $data['contenido'] = 'usuario/nuevo';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        $rut_usuario = $this->request->getPost('rut');

        if(!empty($rut_usuario)){
             
             $usuarioModel = new UsuarioModel();
             $data['datos_usuario'] = $usuarioModel->allFilteredflexline($campo, $rut_usuario);
        }      
        $usuarioModel = new UsuarioModel();
        $data['perfiles'] = $usuarioModel->listaPerfiles();

        return view('dashboard', $data);
    }

  

    public function guardar()
    {
        $usuarioModel = new UsuarioModel();

        $nombre = mb_strtoupper(
            $this->request->getPost('nombre'),
            'UTF-8'
        );
        $email      = $this->request->getPost('email');
        $perfil_id  = $this->request->getPost('perfil_id');
        $rut        = $this->request->getPost('rut');

        $login      = $rut;

        // Password inicial = rut
        $password   = md5($rut);

        $estado     = $this->request->getPost('estado');

        $data = [

            'name'     => $nombre,
            'email'      => $email,
            'perfil_id'  => $perfil_id,
            'rut'        => $rut,
            'login'      => $login,
            'password'   => $password,
            'estado'     => $estado,
            'created'    => date('Y-m-d H:i:s'),
            'updated'    => date('Y-m-d H:i:s')

        ];

        $usuarioModel->guardarUsuario($data);

        return redirect()->to(base_url('usuario/index'));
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