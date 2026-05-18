<?php

namespace App\Requests;

/**
 * Valida y sanitiza los datos del formulario de login.
 */
class LoginRequest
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
            'correo'    => filter_var(trim($input['correo'] ?? ''), FILTER_SANITIZE_EMAIL),
            'contraseña' => trim($input['contraseña'] ?? ''),
        ];
    }

    public function validate(): bool
    {
        $this->errors = [];

        if (empty($this->data['correo'])) {
            $this->errors['correo'] = 'El correo es obligatorio.';
        } elseif (!filter_var($this->data['correo'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['correo'] = 'El formato del correo no es valido.';
        }

        if (empty($this->data['contraseña'])) {
            $this->errors['contraseña'] = 'La contraseña es obligatoria.';
        }

        return empty($this->errors);
    }

    public function getErrors(): array     { return $this->errors; }
    public function get(string $f): string { return $this->data[$f] ?? ''; }
    public function all(): array           { return $this->data; }
}
