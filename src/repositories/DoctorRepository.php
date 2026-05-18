<?php

namespace App\Repositories;

use PDO;
use App\Core\Database;
use App\Models\Doctor;
use App\Models\Especialidad;

class DoctorRepository{

private PDO $db;

public function __construct(){
    $this->db=Database::getInstance()->getConnection();
}

public function findAll(): array 
{
    $stmt=$this->db->query('SELECT * FROM doctores');

    $doctores=[];

    while($data = $stmt->fetch()){
        $doctores[]= new Doctor(
            especialidad_id: (int)$data['especialidad_id'],
            nombre: $data['nombre'],
            telefono: $data['telefono'],
            id: (int)$data['id']
        );
    }

    return $doctores;

}


public function findById(int $id): ?Doctor
{
    $stmt= $this->db->prepare('SELECT * FROM doctores WHERE id=:id');
    $stmt->execute(['id'=> $id]);

    $data = $stmt->fetch();

    if($data){
        return new Doctor(
            especialidad_id: (int)$data['especialidad_id'],
            nombre: $data['nombre'],
            telefono: $data['telefono'],
            id: (int)$data['id']
        );
    }
    return null;
}


public function findByCategory(int $categoryId): array{
    $stmt=$this->db->prepare('SELECT * FROM doctores WHERE especialidad_id = :category_id');
    $stmt->execute(['category_id'=>$categoryId]);

    
    $doctores=[];

    while($data= $stmt->fetch()){
            $doctores[]= new Doctor(
        especialidad_id: (int)$data['especialidad_id'],
        nombre: $data['nombre'],
        telefono: $data['telefono'],
        id: (int)$data['id']
        
            );
    }

    return $doctores;
}

public function save(Doctor $doctor): bool{

    if($doctor->id){
        $stmt = $this->db->prepare(
            'UPDATE doctores SET especialidad_id = :especialidad_id, nombre = :nombre, telefono = :telefono, WHERE id = :id'
        );
        return $stmt->execute([
            'id'          => $doctor->id,
            'especialidad_id' => $doctor->especialidad_id,
            'nombre'       => $doctor->nombre,
            'telefono' => $doctor->telefono,
        ]);
    } else {
        $stmt = $this->db->prepare(
            'INSERT INTO doctores (especialidad_id, nombre, telefono) VALUES (:especialidad_id, :nombre, :telefono)'
        );
        return $stmt->execute([
            'especialidad_id' => $doctor->especialidad_id,
            'nombre'       => $doctor->nombre,
            'telefono' => $doctor->telefono,
        ]);
    }
}

public function delete(int $id): bool{
    $stmt= $this->db->prepare('DELETE FROM doctores WHERE id= :id');
    return $stmt->execute(['id'=> $id]);
}
// $limit = cuantos mostrar por pagina
// $offset = cuantos saltar

public function findAllPaginated(int $limit, int $offset): array{

    $stmt = $this->db->prepare(
        'SELECT * FROM doctores ORDER BY nombre DESC LIMIT :limit OFFSET :offset'
    );
    // bindValue es necesario para LIMIT y OFFSET porque son enteros
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $doctores = [];

    while($data = $stmt->fetch()){
        $doctores[] = new Doctor(
            especialidad_id: (int)$data['especialidad_id'],
            nombre: $data['nombre'],
            telefono: $data['telefono'],
            id:(int)$data['id']
        );
    }

    return $doctores;

}
public function countAll(): int
{
    $stmt =$this->db->query('SELECT COUNT(*) AS total FROM doctores');
    $data = $stmt->fetch();
    return (int)$data['total'];
}
}