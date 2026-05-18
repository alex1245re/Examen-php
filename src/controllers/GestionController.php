<?php

namespace App\Controllers;

use App\Middleware\AdminMiddleware;
use App\Services\DoctorService;
use App\Services\EspecialidadService;


class GestionController extends BaseController
{
    private DoctorService $doctorService;
    private EspecialidadService $especialidadService;

    public function __construct(){
        $this->doctorService = new DoctorService();
        $this->especialidadService = new EspecialidadService();
    }


    public function index(): void{
        AdminMiddleware::check();
        $doctores = $this->doctorService->listar();

        $this->render('gestion/index',[
            'doctores' => $doctores,
        ]);
    }

    public function guardar(): void {
        AdminMiddleware::check();

        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $especialidad_id= trim($_POST['especialidad_id'] ?? '');

        if(empty($nombre) || empty($apellidos) || empty($especialidad_id)){
            $especialidades = $this->especialidadService->listar();
            $this->render('gestion/crear',[
                'especialidades'=>$especialidades,
                'error' => 'RELLENA TODOS LOS CAMPOS'
            ]);
            return;
        }

        $this->doctorService->crear($nombre, $apellidos, $especialidad_id);
    $this->flash('success', 'Doctor creado correctamente');
    $this->redirect('gestion');
    }

    public function editar(string $id): void{
        AdminMiddleware::check();

        $doctor = $this->doctorService->obtener((int)$id);
        $especialidades = $this->especialidadService->listar();

        if($doctor === null){
            $this->redirect('gestion');

        }

        $this->render('gestion/editar',[
            'doctor' => $doctor,
            'especialidades' => $especialidades
        ]);
    }

    public function actualizar(string $id): void{
        AdminMiddleware::check();

        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $especialidad_id= trim($_POST['especialidad_id'] ?? '');

        if(empty($nombre) || empty($apellidos) || empty($especialidad_id)){
            $doctor = $this->doctorService->obtener((int)$id);
            $especialidades = $this->especialidadService->listar();
            $this->render('gestion/editar',[
                'doctor' => $doctor,
                'especialidades' => $especialidades,
                'error' => 'RELLENA TODOS LOS CAMPOS'
            ]);
            return;
        }

        $this->doctorService->actualizar((int)$id, $nombre, $apellidos, $especialidad_id);
$this->flash('success', 'Doctor actualizado correctamente');
$this->redirect('gestion');
    }


    public function eliminar(string $id): void{
        AdminMiddleware::check();
        $this->doctorService->eliminar((int)$id);
    $this->flash('success', 'Doctor eliminado correctamente');
    $this->redirect('gestion');

    }

    //metodo crear doctor
    public function crear(): void{
    AdminMiddleware::check();

    $especialidades = $this->especialidadService->listar();

    $this->render('gestion/crear', [
        'especialidades' => $especialidades
    ]);
    }
}


