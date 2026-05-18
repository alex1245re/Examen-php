<?php

namespace App\Controllers;

class BaseController {

    //renderiza la vista envolviendola entre el header y el footer
    // el primer parametro es la ruta de la vista sin php, por ejemplo 'home'
    //el segundo es un array de varibales que tu creas para las vistas, esas variables luego las puedes usar en las vistas
    // esto se usa mucho para que en las vistas se muestre el titulo, descripcion de algo
    protected function render(string $view, array $data=[]): void{

    extract($data);

    // Inyecta el flash automáticamente si no se ha pasado ya en $data
    if (!isset($flash)) {
        $flash = $this->getFlash();
    }

    $viewPath = __DIR__ . '/../views/' . $view . '.php';

    if(!file_exists($viewPath)){
        if ($view !== 'errors/404' && defined('BASE_PATH')) {
            header('Location: ' . BASE_PATH . '404');
            exit;
        }
        header('HTTP/1.1 404 Not Found');
        echo 'Recurso no encontrado.';
        return;
    }

    require __DIR__ . '/../views/layout/header.php';
    require $viewPath;
    require __DIR__ . '/../views/layout/footer.php';




    }

    // Redirige a una ruta relativa dentro del proyecto usando la constante BASE_PATH
    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_PATH . $url);
        exit;
    }

// Guarda un mensaje flash en la sesión
protected function flash(string $type, string $message): void
{
    // $type puede ser 'success' o 'error'
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

// Obtiene el mensaje flash y lo borra de la sesión
protected function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    // Lo guarda en una variable temporal
    $flash = $_SESSION['flash'];

    // Lo borra de la sesión para que no vuelva a aparecer
    unset($_SESSION['flash']);

    return $flash;
}
}