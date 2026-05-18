<?php

namespace App\Repositories;

use App\Models\Usuario;
use PDO;
use App\Core\Database;

class UsuarioRepository {
    private PDO $db;

    public function __construct(){
        $this->db = Database::getInstance()->getConnection();

    }

    public function findByEmail(string $correo): ?Usuario
    {
        $stmt=$this->db->prepare('SELECT * FROM usuarios WHERE correo = :correo');
        $stmt->execute(['correo'=>$correo]);
        $data= $stmt->fetch();

        if($data){
            return new Usuario(
                nombre:       $data['nombre'],
                apellidos:     $data['apellidos'],
                telefono:     $data['telefono'],
                aseguradora:  $data['aseguradora'], 
                correo:      $data['correo'],
                contraseña:   $data['contraseña'],
                rol:       $data['rol'],
                token_confirmacion:   (bool)$data['token_confirmacion'],
                token_recuperacion: (bool)$data['token_recuperacion'],
                fecha_registro: $data['fecha_registro'],
                confirmado: $data['confirmado'],
                id:(int)$data['id']
            );
            
        }

        return null;
    }
    

    public function save(Usuario $user): bool{
            $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, apellidos, telefono, aseguradora, correo, contraseña, rol, token_confirmacion, token_recuperacion, fecha_registro, confirmado)
            VALUES (:nombre, :apellidos, :telefono, :aseguradora, :correo, :contraseña, :rol, :token_confirmacion, :token_recuperacion, :fecha_registro, :confirmado)'
        );

        return $stmt->execute([
            'nombre'=>$user->nombre,
            'apellidos'=> $user->apellidos,
            'telefono'=> $user->telefono,
            'aseguradora'=> $user->aseguradora,
            'correo'=> $user->correo,
            'contraseña' => password_hash($user->contraseña, PASSWORD_BCRYPT),
            'rol' => 'paciente',
            'token_confirmacion' => null,
            'token_recuperacion' => null,
            'fecha_registro' =>null, 
            'confirmado' => null
        ]);
    }

    public function existsByEmail(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) AS total FROM usuarios WHERE correo = :correo');
        $stmt->execute(['correo' => $email]);
        $data = $stmt->fetch();
        return (int)$data['total'] > 0;
    }
    
public function saveToken(int $userId, string $token): bool
{
    $stmt = $this->db->prepare(
        'UPDATE usuarios SET token_recuperacion = :token_recuperacion WHERE id = :id'
    );
    return $stmt->execute([
        'token_recuperacion' => $token,
        'id'    => $userId
    ]);
}

// Busca un usuario por su token
public function findByToken(string $token): ?Usuario
{
    $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE token_recuperacion = :token_recuperacion OR token_confirmacion = :token_confirmacion');
    $stmt->execute(['token_recuperacion' => $token, 'token_confirmacion' => $token]);
    $data = $stmt->fetch();

    if($data){
        return new Usuario(
            nombre:       $data['nombre'],
            apellido:     $data['apellido'],
            telefono:     $data['telefono'],
            aseguradora:  $data['aseguradora'],
            correo:      $data['correo'],
            contraseña:   $data['contraseña'],
            rol:       $data['rol'],
            token_confirmacion:   (bool)$data['token_confirmacion'],
            token_recuperacion: (bool)$data['token_recuperacion'],
            fecha_registro: $data['fecha_registro'],
            confirmado: $data['confirmado'],
            id:         (int)$data['id']
        );
    }

    return null;
}

// Marca el usuario como verificado y borra el token
public function verificar(int $userId): bool
{
    $stmt = $this->db->prepare(
        'UPDATE usuarios SET confirmado = 1, token_confirmacion = NULL WHERE id = :id'
    );
    return $stmt->execute(['id' => $userId]);
}
    
    }