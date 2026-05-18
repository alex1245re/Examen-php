<?php

namespace App\Controllers;

use App\Services\AuthService;
use App\Requests\LoginRequest;
use App\Requests\UserRequest;

class AuthController extends BaseController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function loginForm(): void{
        if($this->authService->isLogued()){
            $this->redirect('');
        }
        $this->render('auth/login');
    }

    public function registerForm(): void{
    if($this->authService->isLogued()){
        $this->redirect('');
    }
    $this->render('auth/register');
}

    public function login(): void
    {
        $request = new LoginRequest($_POST);

        if (!$request->validate()) {
            $this->render('auth/login', [
                'errors' => $request->getErrors(),
                'old'    => $request->all(),
            ]);
            return;
        }

        $user = $this->authService->login($request->get('correo'), $request->get('contraseña'));

        if ($user === null) {
            $this->render('auth/login', [
                'errors' => ['correo' => 'Correo o contraseña incorrectos, o cuenta sin verificar.'],
                'old'    => $request->all(),
            ]);
            return;
        }

        // Previene session fixation: regenera el ID de sesión al autenticar
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user->id;
        $_SESSION['user_name'] = $user->nombre;
        $_SESSION['user_role'] = $user->rol;

        $this->redirect('');
    }

    public function register(): void
    {
        $request = new UserRequest($_POST);

        if (!$request->validateRegister()) {
            $this->render('auth/register', [
                'errors' => $request->getErrors(),
                'old'    => $request->all(),
            ]);
            return;
        }

        $ok = $this->authService->register(
            $request->get('nombre'),
            $request->get('apellidos'),
            $request->get('telefono'),
            $request->get('correo'),
            $request->get('contraseña'),
            $request->get('aseguradora'),
        );

        if (!$ok) {
            $this->render('auth/register', [
                'errors' => ['correo' => 'El correo ya está registrado.'],
                'old'    => $request->all(),
            ]);
            return;
        }

        $this->flash('success', 'Registro completado. Revisa tu correo para verificar la cuenta.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        // Limpia variables de sesión, destruye la sesión y borra la cookie
        session_unset();
        session_destroy();
        setcookie(session_name(), '', time() - 3600, '/');
        $this->redirect('login');
    }

    public function verificar(string $token): void
    {
        $user = $this->authService->verificarToken($token);

        if ($user === null) {
            $this->render('auth/login', [
                'error' => 'Token inválido o ya verificado.',
            ]);
            return;
        }

        $mailService = new \App\Services\MailService();
        $mailService->enviarBienvenidaConPDF($user->correo, $user->nombre);

        $this->flash('success', '¡Cuenta verificada! Ya puedes iniciar sesión.');
        $this->redirect('login');
    }
}