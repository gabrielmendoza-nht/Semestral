<?php
/**
 * CrudInterface
 * Contrato que deben cumplir todos los modelos con CRUD
 * (Usuario, Tema, Pregunta, Premio, Avatar...). Requisito 13.
 * Una interfaz solo declara QUÉ métodos existen, no CÓMO funcionan.
 */
interface CrudInterface
{
    /** Inserta un registro y devuelve el id nuevo */
    public function crear(array $datos): int;

    /** Busca un registro por su id (null si no existe) */
    public function obtenerPorId(int $id): ?array;

    /** Devuelve todos los registros */
    public function obtenerTodos(): array;

    /** Actualiza un registro; true si todo salió bien */
    public function actualizar(int $id, array $datos): bool;

    /** Elimina un registro; true si todo salió bien */
    public function eliminar(int $id): bool;
}