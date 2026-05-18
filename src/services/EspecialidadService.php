<?php

namespace App\Services;

use App\Repositories\EspecialidadRepository;
use App\Models\Especialidad;

class EspecialidadService{
    private EspecialidadRepository $especialidadRepository;


    public function __construct(){
        $this->especialidadRepository = new EspecialidadRepository();
    }
    public function listar():array{
        return $this->especialidadRepository->findAll();
    }
    public function obtener(int $id): ?Especialidad{

    if($id<=0){
        return null;
    }
    return $this->especialidadRepository->findById($id);
    }
}
