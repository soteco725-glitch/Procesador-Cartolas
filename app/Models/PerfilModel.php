<?php

namespace App\Models;

use CodeIgniter\Model;

class PerfilModel extends Model
{
    

    public function listaPerfil(){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                perfil            
        ");

        return $query->getResultArray();
    }

   public function guardar_perfil($data)
    {
        $db = \Config\Database::connect();

        $db->table('perfil')->insert([

            'name'         => $data['name'],            
            'created'      => date('Y-m-d H:i:s'),
            'updated'      => date('Y-m-d H:i:s')

        ]);

        return true;
    }

    public function actualizar_perfil($id, $data)
    {
        $db = \Config\Database::connect();

        $db->table('perfil')
        ->where('id', $id)
        ->update([

                'name'         => $data['name'],               
                'updated'      => date('Y-m-d H:i:s')

        ]);

        return true;
    }

    public function obteneridPerfil($id){
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                *
            FROM 
                perfil WHERE id = ?           
        ", [$id]);

        return $query->getResultArray();
    }

    public function eliminarPerfil($id)
    {
        $db = \Config\Database::connect();

        $db->table('perfil')
        ->where('id', $id)
        ->delete();

        return true;
    }





}