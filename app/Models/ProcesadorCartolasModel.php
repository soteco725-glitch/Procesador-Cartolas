<?php

namespace App\Models;

use CodeIgniter\Model;

class ProcesadorCartolasModel extends Model
{
    public function lista_bancos()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT
                *
            FROM
                bancos
            WHERE
                estado = 1
        ");

        return $query->getResultArray();
    }

    public function lista_extensiones()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT
                *
            FROM
                extension_archivo
            WHERE
                estado = 1
        ");

        return $query->getResultArray();
    }

   public function n_cuenta_por_banco($banco_id){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                cuentas_bancarias WHERE banco_id = ?           
        ", [$banco_id]);

        return $query->getResultArray();
    }

    public function obtenerslugbanco($banco_id){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                slug
            FROM 
                bancos WHERE id = ?           
        ", [$banco_id]);

        return $query->getResultArray();
    }

    public function insertar_cartola_cabecera($cabecera)
    {
        $db = \Config\Database::connect();

        $db->table('cartola_cabecera_temp_banco')
        ->insert($cabecera);

        return $db->insertID();
    }

    public function insertar_cartola_movimiento($idCartolaTemp, $movimiento)
    {
        $db = \Config\Database::connect();

        $data = [
            'id_cartola_cabecera_temp' => $idCartolaTemp,
            'fecha'       => $movimiento['fecha'],
            'documento'   => $movimiento['documento'],
            'descripcion' => $movimiento['descripcion'],
            'cargo'       => $movimiento['cargos'],
            'abono'       => $movimiento['abonos'],
            'saldo'       => $movimiento['saldos_contables']
        ];

        return $db->table('cartola_movimiento_temp_banco')
                ->insert($data);
    }

    public function leer_cabecera_cartola_banco($id_cartola_cabecera){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                cctb.*, b.banco as banco 
            FROM 
              cartola_cabecera_temp_banco as cctb  
              LEFT JOIN bancos as b ON cctb.id_banco = b.id
              WHERE cctb.id = ?           
        ", [$id_cartola_cabecera]);

        return $query->getRowArray();
    }

     public function leer_movimientos_cartola_banco($id_cartola_cabecera){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
              cartola_movimiento_temp_banco WHERE id_cartola_cabecera_temp = ?           
        ", [$id_cartola_cabecera]);

        return $query->getResultArray();
    }

    public function obtener_listado_cartolas(){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT cctb.*, b.banco, ea.extension as tipo_archivo
            FROM cartola_cabecera_temp_banco AS cctb 
            LEFT JOIN bancos as b ON cctb.id_banco = b.id
            LEFT JOIN extension_archivo as ea ON cctb.id_extension = ea.id
            ");

        return $query->getResultArray();
    }


    public function actualizar_cabecera_banco($id, $data)
    {
        $db = \Config\Database::connect();

        return $db->table('cartola_cabecera_temp_banco')
                ->where('id', $id)
                ->update($data);
    }

    public function insertar_cartola_cabecera_itau($data)
    {
        $db = \Config\Database::connect();

        $db->table('cartola_cabecera_temp_banco_itau')
        ->insert($data);

        return $db->insertID();
    }

    public function insertar_movimiento_itau($idCartolaCabecera, $movimiento)
    {
        $db = \Config\Database::connect();

        $data = [

            'id_cartola_cabecera' => $idCartolaCabecera,

            'fecha'       => $movimiento['fecha'],
            'documento'   => $movimiento['documento'],
            'sucursal'    => $movimiento['sucursal'],
            'descripcion' => $movimiento['descripcion'],

            'cargo'       => $movimiento['cargo'],
            'abono'       => $movimiento['abono'],
            'saldo'       => $movimiento['saldo']
        ];

        return $db->table('cartola_movimientos_temp_banco_itau')
                ->insert($data);
    }

    public function leer_cabecera_cartola_banco_itau($id_cartola_cabecera){
            $db = \Config\Database::connect();

            $query = $db->query("
                SELECT 
                    *
                FROM 
                cartola_cabecera_temp_banco_itau  WHERE id = ?           
            ", [$id_cartola_cabecera]);

            return $query->getRowArray();
    }

     public function leer_movimientos_cartola_banco_itau($id_cartola_cabecera){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
              cartola_movimientos_temp_banco_itau WHERE id_cartola_cabecera = ?           
        ", [$id_cartola_cabecera]);

        return $query->getResultArray();
    }

    

    

    public function configuracion_cartola_cabecera($id_cabecera)
    {
        $db = \Config\Database::connect();

        $query = $db->query(
            "
            SELECT *
            FROM configuracion_cartola_cabecera
            WHERE estado = 1
            AND id_cabecera = ?          
            ",
            [$id_cabecera]
        );

        return $query->getRowArray();
    }

    public function configuracion_cartola_movimiento($id_cabecera){
          $db = \Config\Database::connect();

        $query = $db->query(
            "
            SELECT *
            FROM configuracion_cartola_movimiento
            WHERE estado = 1
            AND id_cabecera = ?          
            ",
            [$id_cabecera]
        );

        return $query->getRowArray();
    }

     public function obtener_configuracion( $id_n_cuenta,
                $tipo_archivo){
          $db = \Config\Database::connect();

        $query = $db->query(
            "
            SELECT *
            FROM configuracion_cartola_cabecera
            WHERE estado = 1
            AND id_ncuenta = ?         
            AND tipo_archivo = ? 
            ",
            [$id_n_cuenta, $tipo_archivo]
        );

        return $query->getResultArray();
    }

    public function leer_configuracion_cabecera($idconfiguracion){
          $db = \Config\Database::connect();

        $query = $db->query(
            "
            SELECT *
            FROM configuracion_cartola_cabecera
            WHERE id = ? 
            ",
            [$idconfiguracion]
        );

        return $query->getRowArray();
    }
    
    public function leer_configuracion_movimiento($id_cabecera)
    {
        $db = \Config\Database::connect();

        $query = $db->query(
            "
            SELECT *
            FROM configuracion_cartola_movimiento
            WHERE estado = 1
            AND id_cabecera = ?
            ",
            [$id_cabecera]
        );

        return $query->getRowArray();
    }

     public function actulizar_cabecera_banco_xlsx($id_cabecera, $data)
    {
        return $this->db->table('cartola_cabecera_temp_banco')
            ->where('id', $id_cabecera)
            ->update($data);
    }

    public function insertar_con_enccar($cabecera)
    {
        $db = \Config\Database::connect();

        $data = [

            'empresa'              => $cabecera['empresa'],
            'fecha_inicio'         => $cabecera['fecha_inicio'],
            'cuenta'               => $cabecera['cuenta'],
            'cartola'              => $cabecera['cartola'],
            'fecha_final'          => $cabecera['fecha_final'],
            'saldo_inicio'         => $cabecera['saldo_inicial'],
            'saldo_final'          => $cabecera['saldo_final'],

            'estado'               => 'GUARDADA',
            'fecha_modif'          => date('Y-m-d H:i:s'),

            'usuario_modif'        => session('usuario'),

            'id_seg_empresa'       => null,
            'id_con_ctacon'        => null,
            'id_seg_usuario'       => null,

            'id_flexline'          => null,
            'fecha_guardado_flexline' => null

        ];

        $db->table('con_enccar')->insert($data);

        return $db->insertID();
    }

    public function actualizar_estado_cartola($idCartola, $estado)
    {
        $db = \Config\Database::connect();

        return $db->table('cartola_cabecera_temp_banco')
            ->where('id', $idCartola)
            ->update([
                'estado' => $estado
            ]);
    }


    public function insertar_con_movcar($idConEnccar, $cabecera, $movimiento, $secuencia)
    {
        $db = \Config\Database::connect();

        $data = [

            'empresa'      => $cabecera['empresa'],
            'fecha'        => $movimiento['fecha'],

            'cuenta'       => $cabecera['cuenta'],
            'cartola'      => $cabecera['cartola'],

            'secuencia'    => $secuencia,

            'referencia'   => null,

            'glosa'        => $movimiento['descripcion'],

            'debe'         => !empty($movimiento['cargo'])
                                ? $movimiento['cargo']
                                : 0,

            'haber'        => !empty($movimiento['abono'])
                                ? $movimiento['abono']
                                : 0,

            'calce_banco'  => null,
            'tipo_documento' => null,
            'calce_fecha' => null,

            'id_seg_empresa' => null,
            'id_con_ctacon'  => null,

            'id_con_enccar' => $idConEnccar

        ];

        $db->table('con_movcar')->insert($data);
        return $db->insertID();

    }

    public function insert_cabecera_flexline($data)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('con_enccar');

        $builder->insert($data);

        return $db->insertID();
    }

    public function insert_movimiento_flexline($data)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('con_movcar');

        $builder->insert($data);

        return $db->insertID();
    }

    public function actulizar_estado_cabecera_importado_flexline($id_cabecera, $data)
    {
        return $this->db->table('cartola_cabecera_temp_banco')
            ->where('id', $id_cabecera)
            ->update($data);
    }

    public function insert_import_flexline($data)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('cartola_importador_flexline');

        $builder->insert($data);

        return $db->insertID();
    }


}