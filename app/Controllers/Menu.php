<?php

namespace App\Controllers;

use App\Models\MenuModel;


class Menu extends BaseController
{
    public function index()
    {
        $data['contenido'] = 'menu/index';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        ///OBTIENE LA LISTA DE MENUS
        $menuModel = new MenuModel();
        $lista_menus = $menuModel->listaMenus();
        $data['listas_menus'] = $lista_menus;

        return view('dashboard', $data);
    }

    public function nuevo_menu()
    {
        $data['contenido'] = 'menu/nuevo_menu';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;
        $menuModel = new MenuModel();
        $menus_padres = $menuModel->obtenerMenusPadrestotales();
        $data['menus_padres'] = $menus_padres;
        return view('dashboard', $data);
    }

    public function editar_menu($id_menu){
        $data['contenido'] = 'menu/editar_menu';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;
        $menuModel = new MenuModel();
        $menus_padres = $menuModel->obtenerMenusPadrestotales();
        $data['menus_padres'] = $menus_padres;

        $campos_menu = $menuModel->obtenerMenusid($id_menu);
        $data['campos_menu'] = $campos_menu;
        return view('dashboard', $data);
    }

    public function acceso($id_menu = null)
    {

        $data['contenido'] = 'menu/acceso';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;

        ///OBTIENE LA LISTA DE MENUS
        $menuModel = new MenuModel();
        $campos_menu = $menuModel->obtenerMenusid($id_menu);
        $nombre_menu = $campos_menu['name'];
        //$data['campos_menu'] = $campos_menu;
        $data['id_menu'] = $id_menu;
        $data['nombre_menu']= $nombre_menu;

        ///OBTIENE LA LISTA DE MENUS PERFILES ASIGNADOS
        $perfiles_asignados = $menuModel->perfiles_asignados($id_menu);
        $data['perfiles_asignados'] = $perfiles_asignados;

        ///OBTIENE LA LISTA DE MENUS PERFILES NO ASIGNADOS
        $perfilesno_asignados = $menuModel->perfilesno_asignados($id_menu);
        //var_dump($perfiles_asignados);
        $data['perfilesno_asignados'] = $perfilesno_asignados;



        return view('dashboard', $data);
       
    }

    public function asignar_perfil($id_menu, $id_perfil)
    {
        
        $menuModel = new MenuModel();
       
        $menuModel->asignar_perfil($id_menu, $id_perfil);

        return redirect()->back();
    }


    public function quitar_perfil($id_menu_perfil)
    {
        
        $menuModel = new MenuModel();
       
        $menuModel->quitar_perfil($id_menu_perfil);

        return redirect()->back();
    }

    public function guardar()
    {
        $menuModel = new MenuModel();

        $data = [

            'name'         => $this->request->getPost('name'),
            'controlador'  => $this->request->getPost('controlador'),
            'accion'       => $this->request->getPost('accion'),
            'orden'        => $this->request->getPost('orden'),
            'hijode'       => $this->request->getPost('hijode'),

        ];

        $menuModel->guardar_menu($data);

        return redirect()->to(base_url('menu/index'));
    }

    public function actualizar($id)
    {
        $menuModel = new MenuModel();

        $data = [

            'name'         => $this->request->getPost('name'),
            'controlador'  => $this->request->getPost('controlador'),
            'accion'       => $this->request->getPost('accion'),
            'orden'        => $this->request->getPost('orden'),
            'hijode'       => $this->request->getPost('hijode'),

        ];

        $menuModel->actualizar_menu($id, $data);

        return redirect()->to(base_url('menu/index'));
    }

    public function eliminar_menu($id)
    {
         $menuModel = new MenuModel();

         $menuModel->eliminarMenu($id);

        return redirect()->to(base_url('menu/index'));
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

