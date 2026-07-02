<?php

namespace App\Controllers;


use App\Models\MenuModel;
use App\Models\ProcesadorCartolasModel;
use App\Models\ConfiguradorCartolaModel;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class Configurador_cartola extends BaseController
{
    public function crear($resultado = null)
    {
        $data['contenido'] = 'Configurador_cartolas/crear';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
        
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $lista_bancos = $ProcesadorCartolasModel->lista_bancos();
        $data['lista_bancos'] = $lista_bancos;

        $lista_extensiones = $ProcesadorCartolasModel->lista_extensiones();
        $data['lista_extensiones'] = $lista_extensiones;

        if(!empty($banco_id)){
            $n_cuenta = $ProcesadorCartolasModel->n_cuenta_por_banco($banco_id);
            $data['n_cuenta'] = $n_cuenta;
            $data['banco_id'] = $banco_id;           
        }

        if(!empty($resultado)){
            $data['resultado'] = $resultado;
            //var_dump($resultado);
        }

        return view('dashboard', $data);
    }

   
    public function buscar_configuracion(){
            $id_banco = $this->request->getPost('id_banco');
            $n_cuenta_banco = $this->request->getPost('n_cuenta_banco');
            $tipo_archivo = $this->request->getPost('tipo_archivo');

            $ruta = WRITEPATH . 'configuraciones/formato.json';

            $configuraciones = json_decode(
                file_get_contents($ruta),
                true
            );

            $configuracionEncontrada = null;

           foreach ($configuraciones as $config) {

                if (
                    $config['id_banco'] == $id_banco &&
                    $config['id_cuenta'] == $n_cuenta_banco &&                    
                    $config['tipo_archivo'] == $tipo_archivo
                ) {
                    $configuracionEncontrada = $config;
                    break;
                }
            }
            if (!$configuracionEncontrada) {

                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'No existe configuración'
                ]);
            }

            return $this->response->setJSON([
                'status' => true,
                'data' => $configuracionEncontrada
            ]);
    }
        

   public function guardar_configuracion_cartola(){
    
    $id_banco = $this->request->getPost('id_banco');
    $n_cuenta_banco = $this->request->getPost('n_cuenta_banco');
    $tipo_archivo = $this->request->getPost('tipo_archivo');
    
    
    // Recibir los datos
    $cabecera = $this->request->getPost('cabecera');
    $movimientos = $this->request->getPost('movimiento');
    $resumen = $this->request->getPost('resumen');

    //var_dump($cabecera);
    //var_dump($movimientos);
   // var_dump($resumen);
    $dataCabecera = [
        'nombre_cliente' => $cabecera['nombre_cliente'] ?? null,
        'cuenta'         => $cabecera['cuenta'] ?? null,
        'saldo_inicial'  => $cabecera['saldo_inicial'] ?? null,
        'saldo_final'    => $cabecera['saldo_final'] ?? null,
        'fecha_desde'    => $cabecera['fecha_desde'] ?? null,
        'fecha_hasta'    => $cabecera['fecha_hasta'] ?? null,

        'estado'         => 1,
        'id_banco'       => $id_banco,
        'id_ncuenta'     => $n_cuenta_banco,
        'tipo_archivo'   => $tipo_archivo
    ];

    $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
    $idConfiguracion = $ConfiguradorCartolaModel->insertar_configuracion_cartola_cabecera($dataCabecera);
   
    $dataMovimiento = [
        'fecha'             => $movimientos['fecha'] ?? null,
        'documento'         => $movimientos['documento'] ?? null,
        'descripcion'       => $movimientos['descripcion'] ?? null,
        'cargos'            => $movimientos['cargos'] ?? null,
        'abonos'            => $movimientos['abonos'] ?? null,
        'saldos_contables'  => $movimientos['saldos_contables'] ?? null,
        'desde'             => $movimientos['desde'] ?? null,
        

        'estado'            => 1,
        'tipo_archivo'      => $tipo_archivo,
        'id_cabecera'       => $idConfiguracion
    ];

    $idMovimiento = $ConfiguradorCartolaModel->insertar_configuracion_cartola_movimiento($dataMovimiento);

    return redirect()->to(
            base_url('Configurador_cartola/listado_configuracion_cartola')
        );
    //return redirect()->back()->with('exito', 'Configuracion Guardada con exito');
    
    //var_dump($idConfiguracion);
   // var_dump();
   // exit();
    }

    public function listado_configuracion_cartola(){
        $data['contenido'] = 'Configurador_cartolas/listado';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;       
        
        $ProcesadorCartolasModel = new ProcesadorCartolasModel();
        $lista_bancos = $ProcesadorCartolasModel->lista_bancos();
        $data['lista_bancos'] = $lista_bancos;

        

        if(!empty($banco_id)){
            $n_cuenta = $ProcesadorCartolasModel->n_cuenta_por_banco($banco_id);
            $data['n_cuenta'] = $n_cuenta;
            $data['banco_id'] = $banco_id;           
        }

        if(!empty($resultado)){
            $data['resultado'] = $resultado;
           // var_dump($resultado);
        }

        $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
        $listado_configuraciones = $ConfiguradorCartolaModel->listado_configuraciones();
        $data['listado_configuraciones'] = $listado_configuraciones;

        return view('dashboard', $data);
    }

    public function detalle_configuracion_cartolas($id_cabecera){
        $data['contenido'] = 'Configurador_cartolas/detalle';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;                     
        $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
        $configuracion_cartola_cabecera = $ConfiguradorCartolaModel->configuracion_cartola_cabecera($id_cabecera);
        $data['configuracion_cartola_cabecera'] = $configuracion_cartola_cabecera;
        $configuracion_cartola_movimiento = $ConfiguradorCartolaModel->configuracion_cartola_movimiento($id_cabecera);
        $data['configuracion_cartola_movimiento'] = $configuracion_cartola_movimiento;        
        return view('dashboard', $data);

    }

    public function editar_configuracion_cartolas($id_cabecera){
       $data['contenido'] = 'Configurador_cartolas/editar';
        ///OBTIENE LOS MENUS DE LOS USUARIOS
        $menus = $this->get_menu_by_perfil();
        $data['menus'] = $menus;                     
        $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
        $configuracion_cartola_cabecera = $ConfiguradorCartolaModel->configuracion_cartola_cabecera($id_cabecera);
        $data['configuracion_cartola_cabecera'] = $configuracion_cartola_cabecera;
        $configuracion_cartola_movimiento = $ConfiguradorCartolaModel->configuracion_cartola_movimiento($id_cabecera);
        $data['configuracion_cartola_movimiento'] = $configuracion_cartola_movimiento;        
        return view('dashboard', $data);
    }

    public function actualizar_configuracion_cartolas(){
        $id_configuracion = $this->request->getPost('id_configuracion');
        $cabecera = $this->request->getPost('cabecera');
        $movimientos = $this->request->getPost('movimiento');

        $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
        $ConfiguradorCartolaModel->actualizar_configuracion_cartola_cabecera($id_configuracion, $cabecera);
        $ConfiguradorCartolaModel->actualizar_configuracion_cartola_movimiento($id_configuracion, $movimientos);
        return redirect()->to(
            base_url('Configurador_cartola/listado_configuracion_cartola')
        );
    }

    public function eliminar_configuracion_cartolas($id_cabecera){
        $ConfiguradorCartolaModel = new ConfiguradorCartolaModel();
        $ConfiguradorCartolaModel->eliminar_configuracion_cartolas($id_cabecera);
        return redirect()->to(
            base_url('Configurador_cartola/listado_configuracion_cartola')
        );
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