<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfiguradorCartolaModel extends Model
{
    public function insertar_configuracion_cartola_cabecera($cabecera)
    {
        $db = \Config\Database::connect();

        $db->table('configuracion_cartola_cabecera')
        ->insert($cabecera);

        return $db->insertID();
    }

    public function insertar_configuracion_cartola_movimiento($movimiento)
    {
        $db = \Config\Database::connect();

        $db->table('configuracion_cartola_movimiento')
        ->insert($movimiento);

        return $db->insertID();
    }
    
    public function listado_configuraciones(){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT ccc.*, cb.numero_cuenta as n_cuenta, b.banco FROM configuracion_cartola_cabecera as ccc 
            LEFT JOIN bancos as b ON ccc.id_banco = b.id
            LEFT JOIN cuentas_bancarias as cb ON ccc.id_ncuenta = cb.id
            WHERE ccc.estado = 1;          
        ");

        return $query->getResultArray();
    }

    public function configuracion_cartola_cabecera($id_cabecera)
    {
        $db = \Config\Database::connect();

        $query = $db->query(
            "SELECT ccc.*, b.banco, cb.numero_cuenta FROM `configuracion_cartola_cabecera` as ccc
            LEFT JOIN bancos as b ON ccc.id_banco = b.id
            LEFT JOIN cuentas_bancarias as cb ON ccc.id_ncuenta = cb.id
            WHERE ccc.id = ?",
            [$id_cabecera]
        );

        return $query->getRowArray();
    }

    public function configuracion_cartola_movimiento($id_cabecera)
    {
        $db = \Config\Database::connect();

        $query = $db->query(
            "SELECT * 
            FROM configuracion_cartola_movimiento 
            WHERE id = ?",
            [$id_cabecera]
        );

        return $query->getRowArray();
    }

     public function eliminar_configuracion_cartolas($id)
    {
            $db = \Config\Database::connect();

            $data = [
                'estado' => '2'
            ];

            return $db->table('configuracion_cartola_cabecera')
                    ->where('id', $id)
                    ->update($data);
    }

    public function actualizar_configuracion_cartola_cabecera($id, $cabecera)
    {
        $data = [
            'nombre_cliente' => $cabecera['nombre_cliente'] ?? null,
            'cuenta'         => $cabecera['cuenta'] ?? null,
            'numero_cartola' => $cabecera['n_cartola'] ?? null,
            'saldo_inicial'  => $cabecera['saldo_inicial'] ?? null,
            'saldo_final'    => $cabecera['saldo_final'] ?? null,
            'fecha_desde'    => $cabecera['fecha_desde'] ?? null,
            'fecha_hasta'    => $cabecera['fecha_hasta'] ?? null,
        ];

        return $this->db->table('configuracion_cartola_cabecera')
            ->where('id', $id)
            ->update($data);
    }

    public function actualizar_configuracion_cartola_movimiento($id, $movimientos)
    {
        $data = [
            'fecha'             => $movimientos['fecha'] ?? null,
            'documento'         => $movimientos['documento'] ?? null,
            'descripcion'       => $movimientos['descripcion'] ?? null,
            'cargos'            => $movimientos['cargos'] ?? null,
            'abonos'            => $movimientos['abonos'] ?? null,
            'saldos_contables'  => $movimientos['saldos_contables'] ?? null,
            'desde'             => $movimientos['desde'] ?? null
        ];

        return $this->db->table('configuracion_cartola_movimiento')
            ->where('id_cabecera', $id)
            ->update($data);
    }

    public function buscar_campos_configuracion($extension_id, $cuenta_id, $banco_id)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT *
            FROM campos_configuracion_cartola
            WHERE id_banco = ?
            AND id_cuenta = ?
            AND tipo_archivo = ?
            AND estado = 1
        ", [
            $banco_id,
            $cuenta_id,
            $extension_id
        ]);

        return $query->getRowArray();
    }    

}