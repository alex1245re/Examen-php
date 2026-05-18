<?php

namespace App\Middleware;

/**
 * Contrato que deben implementar todos los middleware.
 * check() se llama al inicio de cualquier acción protegida.
 */
interface MiddlewareInterface
{
    public static function check(): void;
}
