<?php

namespace App\Controllers;


use App\Services\DoctorService;
use App\Services\EspecialidadService;


class DoctorController extends BaseController
{

private DoctorService $doctorService;
private EspecialidadService $especialidadService;



public function __construct(){
    $this->doctorService = new DoctorService();
    $this->especialidadService = new EspecialidadService();
}


public function ver(string $id): void{
    $doctor=$this->doctorService->obtener((int)$id);

    //si no existe mandamos 404
    if($doctor === null){
        header('HTTP/1.1 404 Not Found');
        echo 'doctor no encontrado';
        return;
    }

    //obetenemos tambien la especialidad del doctor para mostrarla en la vista
    $especialidad= $this->especialidadService->obtener($doctor->especialidad_id);

    $this->render('doctores/ver', [
        'doctor'=>$doctor,
        'especialidad'=>$especialidad,
    ]);
}
public function porCategoria(string $id): void {
    $especialidad= $this->especialidadService->obtener((int)$id);

    if($especialidad === null){
        header('HTTP/1.1 404 Not Found');
        return;
    }

    $doctores = $this->doctorService->listarPorEspecialidad((int)$id);

    $this->render('doctores/especialidad',[
        'especialidad'=>$especialidad,
        'doctores'=> $doctores
    ]);
}
}