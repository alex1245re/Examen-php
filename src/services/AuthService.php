<?php

namespace App\Services;


use App\Models\Usuario;
use App\Repositories\UsuarioRepository;
use App\Services\MailService;

class AuthService {
    private UsuarioRepository $userRepository;


    public function __construct(){
        $this->userRepository= new UsuarioRepository;
    }

    public function login(string $correo, string $contraseña): ?Usuario
    {
        $user = $this->userRepository->findByEmail($correo);

        if($user === null){
            return null;
        }

        if(!password_verify($contraseña, $user->contraseña)){
            return null;
        }

        if(!$user->confirmado){
            return null;
        }

        return $user;
    }

public function register(string $nombre,string $apellidos, string $telefono,string $aseguradora, string $correo, string $contraseña): bool
{
    if($this->userRepository->existsByEmail($correo)){
        return false;
    }

    $user = new Usuario(
        nombre:$nombre,
        apellidos:$apellidos,
        telefono:$telefono,
        aseguradora:$aseguradora,
        correo:$correo,
        contraseña: password_hash($contraseña, PASSWORD_BCRYPT),
        rol: 'paciente',
        token_confirmacion: false,
        token_recuperacion: false,
        fecha_registro: date('Y-m-d H:i:s'),
        confirmado: false
    );

    $ok = $this->userRepository->save($user);

    /*if($ok){
        $userGuardado = $this->userRepository->findByEmail($correo);

        // Genera un token único
        $token = bin2hex(random_bytes(32));

        // Guarda el token en la BD
        $this->userRepository->saveToken($userGuardado->id, $token);

        // Envía email de verificación con el enlace y el token
        $mailService = new MailService();
        $mailService->enviarVerificacion($correo, $nombre, $token);
    }
*/
    return $ok;
}


    public function logout(): void{
        session_destroy();

    }

    
    public function isLogued(): bool{
        return isset($_SESSION['user_id']);
    }

public function verificarToken(string $token): ?Usuario{
    $user = $this->userRepository->findByToken($token);

    if($user === null){
        return null;
    }

    $this->userRepository->verificar($user->id);

    return $user;
    }
}






