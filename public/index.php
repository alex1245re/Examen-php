<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Carga el autoloader de Composer
require __DIR__ . '/../vendor/autoload.php';

// Carga variables de entorno con vlucas/phpdotenv
use Dotenv\Dotenv;
use App\Core\Router;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

session_start();

// Constante de URL base del proyecto (ajustar si cambia la ubicación)
define('BASE_PATH',   '/Proyecto-repaso/public/');
define('UPLOADS_URL', '/Proyecto-repaso/public/uploads/');

// Crear el router y cargar las rutas desde routes/web.php
$router = new Router();
require_once __DIR__ . '/../routes/web.php';

$router->dispatch();