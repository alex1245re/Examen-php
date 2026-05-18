<?php

namespace App\Middleware;


class AdminMiddleware implements MiddlewareInterface
{
    //este metodo se llama al principio de cualquier accion que requiera ser admin
    public static function check(): void{
        // Primero se comprueba si hay sesion activa
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_PATH . 'login');
            exit;
        }

        // Luego comprueba si el rol es admin
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: ' . BASE_PATH);
            exit;
        }

        //si llega aqui es admin y puede continuar
    }
}