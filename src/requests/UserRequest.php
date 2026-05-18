<?php

namespace App\Requests;

/**
 * Valida y sanitiza los datos del formulario de registro.
 */
class UserRequest
{
    private array $errors = [];
    private array $data   = [];

    public function __construct(array $input)
    {
        $this->data = $this->sanitize($input);
    }

    private function sanitize(array $input): array
    {
        return [
            'nombre'             => htmlspecialchars(trim($input['nombre'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'correo'            => filter_var(trim($input['correo'] ?? ''), FILTER_SANITIZE_EMAIL),
            'contraseña'         => trim($input['contraseña'] ?? ''),
            'confimar_contraseña' => trim($input['confimar_contraseña'] ?? ''),
            'apellidos'         => htmlspecialchars(trim($input['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'telefono'         => htmlspecialchars(trim($input['telefono'] ?? ''), ENT_QUOTES, 'UTF-8'),
            'aseguradora'      => htmlspecialchars(trim($input['aseguradora'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ];
    }

    public function validateRegister(): bool
    {
        $this->errors = [];

        if (empty($this->data['nombre'])) {
            $this->errors['nombre'] = 'El nombre es obligatorio.';
        } elseif (strlen($this->data['nombre']) < 3) {
            $this->errors['nombre'] = 'El nombre debe tener al menos 3 caracteres.';
        }

        if (empty($this->data['correo'])) {
            $this->errors['correo'] = 'El correo es obligatorio.';
        } elseif (!filter_var($this->data['correo'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['correo'] = 'El formato del correo no es valido.';
        }

        if (empty($this->data['contraseña'])) {
            $this->errors['contraseña'] = 'La contraseña es obligatoria.';
        } elseif (strlen($this->data['contraseña']) < 8) {
            $this->errors['contraseña'] = 'La contraseña debe tener al menos 8 caracteres.';
        } elseif (strlen($this->data['contraseña']) > 50) {
            $this->errors['contraseña'] = 'La contraseña no puede superar los 50 caracteres.';
        } elseif (!preg_match('/[A-Za-z]/', $this->data['contraseña'])
            || !preg_match('/\d/', $this->data['contraseña'])
            || !preg_match('/[^A-Za-z\d]/', $this->data['contraseña'])) {
            $this->errors['contraseña'] = 'La contraseña debe incluir letras, números y al menos un símbolo.';
        }

        if (empty($this->data['confimar_contraseña'])) {
            $this->errors['confimar_contraseña'] = 'Debes confirmar la contraseña.';
        } elseif ($this->data['contraseña'] !== $this->data['confimar_contraseña']) {
            $this->errors['confimar_contraseña'] = 'Las contraseñas no coinciden.';
        }

        if (empty($this->data['apellidos'])) {
            $this->errors['apellidos'] = 'El apellido es obligatorio.';
        } elseif (strlen($this->data['apellidos']) < 3) {
            $this->errors['apellidos'] = 'El apellido debe tener al menos 3 caracteres.';
        }

        if (empty($this->data['telefono'])) {
            $this->errors['telefono'] = 'El teléfono es obligatorio.';
        } elseif (!preg_match('/^\+?\d{7,15}$/', $this->data['telefono'])) {
            $this->errors['telefono'] = 'El formato del teléfono no es válido.';
        }

        if (empty($this->data['aseguradora'])) {
            $this->errors['aseguradora'] = 'La aseguradora es obligatoria.';
        } elseif (strlen($this->data['aseguradora']) < 3) {
            $this->errors['aseguradora'] = 'La aseguradora debe tener al menos 3 caracteres.';
        }

        if (strlen($this->data['nombre']) > 100) {
            $this->errors['nombre'] = 'El nombre no puede superar los 100 caracteres.';
        }

        if (strlen($this->data['apellidos']) > 100) {
            $this->errors['apellidos'] = 'El apellido no puede superar los 100 caracteres.';
        }

        if (strlen($this->data['aseguradora']) > 100) {
            $this->errors['aseguradora'] = 'La aseguradora no puede superar los 100 caracteres.';
        }

        return empty($this->errors);
    }

    public function getErrors(): array  { return $this->errors; }
    public function get(string $f): string { return $this->data[$f] ?? ''; }
    public function all(): array        { return $this->data; }
}
