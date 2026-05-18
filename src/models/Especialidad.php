<?php

namespace App\Models;

class Especialidad{

public ?int $id;
public string $nombre;
public function __construct(
    string $nombre,
    ?int $id=null
){
    $this->id=$id;
    $this->nombre=$nombre;
}
}