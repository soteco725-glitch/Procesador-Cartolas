<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    public function obtenerMenusPadres($perfil_id)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                m.*

            FROM 
                menu_perfil as mp

            INNER JOIN menu as m 
                ON mp.menu_id = m.id

            WHERE 
                mp.perfil_id = ?
                AND m.hijode = 0

            ORDER BY 
                m.name ASC
        ", [$perfil_id]);

        return $query->getResultArray();
    }

    public function obtenerMenusPadrestotales(){
        $db = \Config\Database::connect();

        $query = $db->query("
           SELECT id, name
            FROM menu
            WHERE hijode = 0
            ORDER BY name ASC
        ");

        return $query->getResultArray();
    }
    
    public function guardar_menu($data)
    {
        $db = \Config\Database::connect();

        $db->table('menu')->insert([

            'name'         => $data['name'],
            'controlador'  => $data['controlador'],
            'accion'       => $data['accion'],
            'orden'        => $data['orden'],
            'hijode'       => $data['hijode'] ?: 0,
            'created'      => date('Y-m-d H:i:s'),
            'updated'      => date('Y-m-d H:i:s'),

        ]);

        return true;
    }

    public function actualizar_menu($id, $data)
    {
        $db = \Config\Database::connect();

        $db->table('menu')
        ->where('id', $id)
        ->update([

                'name'         => $data['name'],
                'controlador'  => $data['controlador'],
                'accion'       => $data['accion'],
                'orden'        => $data['orden'],
                'hijode'       => $data['hijode'] ?: 0,
                'updated'      => date('Y-m-d H:i:s'),

        ]);

        return true;
    }

    public function eliminarMenu($id)
    {
        $db = \Config\Database::connect();

        $db->table('menu')
        ->where('id', $id)
        ->delete();

        return true;
    }



   public function obtenerMenusHijos($id_menu)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                menu
            WHERE 
                hijode = ?
        ", [$id_menu]);

        return $query->getResultArray();
    }

    public function listaMenus(){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                menu            
        ");

        return $query->getResultArray();
    }

    public function obtenerMenusid($id)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                menu
            WHERE 
                id = ?
        ", [$id]);

        return $query->getRowArray();
    }


     public function perfiles_asignados($id_menu)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
           SELECT p.*, mp.id as id_menu_perfil FROM perfil as p 
            INNER JOIN menu_perfil as mp 
            ON p.id = mp.perfil_id
            WHERE mp.menu_id = ?;
        ", [$id_menu]);

        return $query->getResultArray();
    }

    public function perfilesno_asignados($id_menu)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT p.*
            FROM perfil p
            LEFT JOIN menu_perfil mp 
                ON p.id = mp.perfil_id 
                AND mp.menu_id = ?
            WHERE mp.perfil_id IS NULL
        ", [$id_menu]);

        return $query->getResultArray();
    }

    public function asignar_perfil($id_menu, $id_perfil)
    {
        $db = \Config\Database::connect();

        // validar si ya existe
        $query = $db->query("
            SELECT *
            FROM menu_perfil
            WHERE menu_id = ?
            AND perfil_id = ?
        ", [$id_menu, $id_perfil]);

        $existe = $query->getRow();

        if(!$existe){

            $db->query("
                INSERT INTO menu_perfil(
                    menu_id, 
                    perfil_id,
                    created,
                    updated
                )
                VALUES(?, ?, NOW(), NOW())
            ", [$id_menu, $id_perfil]);

        }

        return true;
    }

    public function quitar_perfil($id_menu_perfil)
    {
        $db = \Config\Database::connect();

        $db->query("
            DELETE FROM menu_perfil 
            WHERE id = ?
        ", [$id_menu_perfil]);

        return true;
    }



}