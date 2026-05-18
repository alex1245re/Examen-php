<?php

namespace App\Models;

class Usuario
{
    public ?int $id;
    public string $nombre;
    public string $apellidos;
    public string $telefono;
    public string $aseguradora;
    public string $correo;
    public string $contraseña;
    public string $rol;
    public bool $token_confirmacion;
    public bool $token_recuperacion;
    public string $fecha_registro;
    public string $confirmado;

    public function __construct(
        ?int $id = null,
        string $nombre,
        string $apellidos,
        string $telefono,
        string $aseguradora,
        string $correo,
        string $contraseña,
        string $rol = 'paciente',
        bool $token_confirmacion = false,
        bool $token_recuperacion = false,
        string $fecha_registro = '',
        string $confirmado = ''
    ) { 
        $this->id         = $id;
        $this->nombre     = $nombre;
        $this->apellidos   = $apellidos;
        $this->telefono   = $telefono;
        $this->aseguradora = $aseguradora;
        $this->correo     = $correo;
        $this->contraseña   = $contraseña;
        $this->rol        = $rol;
        $this->token_confirmacion = $token_confirmacion;
        $this->token_recuperacion = $token_recuperacion;
        $this->fecha_registro = $fecha_registro;
        $this->confirmado = $confirmado;
    }
}