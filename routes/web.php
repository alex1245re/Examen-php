<?php

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DoctorController;
use App\Controllers\GestionController;
use App\Controllers\ErrorController;

// --- Inicio ---
$router->get('', [HomeController::class, 'index']);

// --- Doctores ---
$router->get('doctores/{id}', [DoctorController::class, 'ver']);

// --- Autenticación ---
$router->get('login',    [AuthController::class, 'loginForm']);
$router->post('login',   [AuthController::class, 'login']);

$router->get('registro',  [AuthController::class, 'registerForm']);
$router->post('registro', [AuthController::class, 'register']);

$router->get('logout', [AuthController::class, 'logout']);

// --- Verificación de email ---
$router->get('verificar/{token}', [AuthController::class, 'verificar']);

// --- Categorías ---
$router->get('categorias/{id}', [DoctorController::class, 'porCategoria']);

// --- Gestión (protegida por AdminMiddleware) ---
$router->get('gestion',                [GestionController::class, 'index']);
$router->get('gestion/crear',          [GestionController::class, 'crear']);
$router->post('gestion/crear',         [GestionController::class, 'guardar']);
$router->get('gestion/editar/{id}',    [GestionController::class, 'editar']);
$router->post('gestion/editar/{id}',   [GestionController::class, 'actualizar']);
$router->get('gestion/eliminar/{id}',  [GestionController::class, 'eliminar']);

// --- Error ---
$router->get('404', [ErrorController::class, 'notFound']);
