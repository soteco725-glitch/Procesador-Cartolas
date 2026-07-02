<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    public function login($usuario)
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT
                id,
                login,
                password,
                perfil_id
            FROM
                usuario
            WHERE
                login = ?
        ", [$usuario]);

        return $query->getRowArray();
    }

    public function listaUsuarios()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                u.*,
                p.name as perfil
            FROM usuario u
            LEFT JOIN perfil p
                ON p.id = u.perfil_id
        ");

        return $query->getResultArray();
    }

     public function listaPerfiles()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT * FROM perfil
        ");

        return $query->getResultArray();
    }


  

    public function guardarUsuario($data)
    {
        $db = \Config\Database::connect();

        $db->table('usuario')->insert([

            'name'     => $data['name'],
            'email'      => $data['email'],
            'perfil_id'  => $data['perfil_id'],
            'rut'        => $data['rut'],
            'login'      => $data['login'],
            'password'   => $data['password'],
            'estado'     => $data['estado'],
            'created'    => $data['created'],
            'updated'    => $data['updated']

        ]);

        return true;
    }


}