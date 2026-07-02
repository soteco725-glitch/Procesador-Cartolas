<?php

namespace App\Controllers;

use App\Models\PerfilModel;
use App\Models\MenuModel;

class Perfil extends BaseController
{

   public function index()
    {
        $data['contenido'] = 'perfil/index';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;
        
        ///OBTIENE LA LISTA DE PERFILES
        $perfilModel = new PerfilModel();
        $data['lista_perfiles'] = $perfilModel->listaPerfil();

        return view('dashboard', $data);
    }


    public function nuevo(){
        $data['contenido'] = 'perfil/nuevo_perfil';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;
        
        return view('dashboard', $data);
    }

    public function guardar()
    {
        $perfilModel = new PerfilModel();

        $data = [

            'name' => $this->request->getPost('name')            

        ];

        $perfilModel->guardar_perfil($data);

        return redirect()->to(base_url('perfil/index'));
    }

    public function editar_perfil($id){
        $data['contenido'] = 'perfil/editar_perfil';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        $perfilModel = new PerfilModel();
        $data['campos_perfil'] = $perfilModel->obteneridPerfil($id);
        
        return view('dashboard', $data);
    }

    public function actualizar($id)
    {
         $perfilModel = new PerfilModel();

        $data = [

            'name' => $this->request->getPost('name')

        ];

        $perfilModel->actualizar_perfil($id, $data);

        return redirect()->to(base_url('perfil/index'));
    }

     public function eliminar_perfil($id)
    {
        $perfilModel = new PerfilModel();

        $perfilModel->eliminarPerfil($id);

        return redirect()->to(base_url('perfil/index'));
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