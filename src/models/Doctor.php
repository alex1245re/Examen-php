<?php

namespace App\Models;

class Doctor{
    public ?int $id;
    public string $nombre;
    public int $especialidad_id;
    public string $telefono;

    public function __construct(
        ?int $id = null,
        string $nombre,
        int $especialidad_id,
        string $telefono,
    ) {
        $this->id = $id;
        $this->especialidad_id = $especialidad_id;
        $this->nombre = $nombre;
        $this->telefono = $telefono;
    }
}