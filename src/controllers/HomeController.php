<?php

namespace App\Controllers;

use App\Services\DoctorService;
use App\Services\EspecialidadService;


class HomeController extends BaseController 
{
    private DoctorService $doctorService;
    private EspecialidadService $especialidadService;

    public function __construct()
    {
        $this->doctorService = new DoctorService();
        $this->especialidadService = new EspecialidadService();
    }

    public function index(): void{

        // Recoge el número de página de la URL (?page=2)
        // Si no viene ninguno usa la página 1 por defecto
        $page = (int)($_GET['page'] ?? 1);

        // Nos aseguramos de que la página no sea menor que 1
        if($page < 1) $page = 1;

        // Pide los datos paginados al servicio
        $paginacion = $this->doctorService->listarPaginado($page);
        $categorias = $this->especialidadService->listar();

        $this->render('home', [
            'doctores'  => $paginacion['doctores'],
            'especialidades' => $categorias,
            'page'       => $paginacion['page'],
            'totalPages' => $paginacion['totalPages'],
            'total'      => $paginacion['total']
        ]);
}
}