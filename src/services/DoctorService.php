<?php

namespace App\Services;

use App\Repositories\DoctorRepository;
use App\Models\Doctor;

class DoctorService{

private DoctorRepository $doctorRepository;

public function __construct(){
    $this->doctorRepository= new DoctorRepository();
}

public function listar(): array{
    return $this->doctorRepository->findAll();
}

public function obtener(int $id): ?Doctor
{
    if($id<=0){
        return null;
    }

    return $this->doctorRepository->findById($id);
}

public function listarPorEspecialidad(int $especialidadId): array{
    if($especialidadId<=0){
        return [];
    }
    return $this->doctorRepository->findByCategory($especialidadId);
}

public function crear(string $name, string $telefono, int $especialidad_id): bool{
    $doctor= new Doctor(
        especialidad_id: $especialidad_id,
        nombre: $name,
        telefono: $telefono,
    );
    return $this->doctorRepository->save($doctor);
}


//metodo para actualizar
public function actualizar(int $id, string $name, string $telefono, int $especialidad_id): bool{
    $doctor= $this->doctorRepository->findById($id);

    if($doctor === null){
        return false;
    }

    $doctor->nombre= $name;
    $doctor->telefono= $telefono;
    $doctor->especialidad_id = $especialidad_id;

    return $this->doctorRepository->save($doctor);
}

public function eliminar(int $id):bool{
    return $this->doctorRepository->delete($id);
}

public function listarPaginado(int $page = 1, int $perPage = 4): array
{
    // Calculamos el offset según la página actual
    // Página 1 → offset 0, Página 2 → offset 3, Página 3 → offset 6
    $offset = ($page - 1) * $perPage;

    // Total de doctores para calcular cuántas páginas hay
    $total = $this->doctorRepository->countAll();

    // Cuántas páginas hay en total — ceil() redondea hacia arriba
    // Si hay 7 doctores y mostramos 3 por página → ceil(7/3) = 3 páginas
    $totalPages = (int)ceil($total / $perPage);

    // Los doctores de esta página
    $doctores = $this->doctorRepository->findAllPaginated($perPage, $offset);

    // Devolvemos todo junto en un array
    return [
        'doctores'   => $doctores,
        'page'        => $page,
        'totalPages'  => $totalPages,
        'total'       => $total
    ];
}

}