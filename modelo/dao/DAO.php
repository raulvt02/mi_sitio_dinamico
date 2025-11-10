<?php
// modelo/dao/DAO.php
require_once __DIR__ . '/DAOInterface.php';

abstract class DAO implements DAOInterface {
    protected PDO $pdo;
    protected string $tabla;

    public function __construct(PDO $pdo, string $tabla) {
        if (empty($tabla)) {
            throw new LogicException('Debe especificarse una tabla para el DAO.');
        }
        $this->pdo = $pdo;
        $this->tabla = $tabla;
    }


    public function eliminar(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->tabla} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function buscarPorId(int $id): ?object {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tabla} WHERE id = ?");
        $stmt->execute([$id]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ? $this->crearEntidad($fila) : null;
    }

    abstract protected function crearEntidad(array $fila): object;

    abstract public function guardar(object $entidad): bool;
    abstract public function listar(): array;
}
