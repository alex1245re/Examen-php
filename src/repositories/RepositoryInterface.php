<?php

namespace App\Repositories;

/**
 * Contrato base que deben cumplir todos los repositorios.
 * Define las cuatro operaciones CRUD comunes: buscar por ID,
 * listar todos, guardar (crear/actualizar) y eliminar.
 */
interface RepositoryInterface
{
    public function findById(int $id): ?object;
    public function findAll(): array;
    public function save(object $entity): bool;
    public function delete(int $id): bool;
}
