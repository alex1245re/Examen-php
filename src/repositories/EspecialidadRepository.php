<?php

namespace App\Repositories;

use PDO;
use App\Core\Database;
use App\Models\Especialidad;

class EspecialidadRepository{
    private PDO $db;

public function __construct(){

$this->db = Database::getInstance()->getConnection();

}
public function findAll(): array{

$stmt = $this->db->query('SELECT * FROM especialidades ORDER BY nombre ASC');
$especialidades=[];


while($data=$stmt->fetch()){
    $especialidades[]=new Especialidad(
        nombre: $data['nombre'],
        id: (int)$data['id']
    );
}
return $especialidades;
}

public function findById(int $id): ?Especialidad
{
    $stmt=$this->db->prepare('SELECT * FROM especialidades WHERE id=:id');

    $stmt->execute(['id'=>$id]);
    $data=$stmt->fetch();
    if($data){
        return new Especialidad (
            nombre: $data['nombre'],
            id: (int)$data['id']
        );
    }
    return null;
}
}