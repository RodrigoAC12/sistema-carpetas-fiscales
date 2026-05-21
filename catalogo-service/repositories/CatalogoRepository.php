<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

final class CatalogoRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = CatalogoDatabase::connect();
    }

    public function createFiscalia(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO fiscalias (codigo, nombre, estado) VALUES (:codigo, :nombre, 1)');
        $stmt->execute([
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateFiscalia(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE fiscalias SET codigo = :codigo, nombre = :nombre WHERE id = :id');
        return $stmt->execute([
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':id' => $id,
        ]);
    }

    public function setFiscaliaEstado(int $id, int $estado): bool
    {
        $stmt = $this->db->prepare('UPDATE fiscalias SET estado = :estado WHERE id = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $id]);
    }

    public function fiscalias(): array
    {
        $stmt = $this->db->query('SELECT * FROM fiscalias ORDER BY nombre ASC');
        return $stmt->fetchAll();
    }

    public function findFiscalia(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM fiscalias WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findFiscaliaByCodigo(string $codigo, ?int $excludeId = null): ?array
    {
        $sql = 'SELECT * FROM fiscalias WHERE codigo = :codigo';
        $params = [':codigo' => $codigo];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function createDespacho(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO despachos (fiscalia_id, codigo, nombre, estado)
             VALUES (:fiscalia_id, :codigo, :nombre, 1)'
        );
        $stmt->execute([
            ':fiscalia_id' => $data['fiscalia_id'],
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateDespacho(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE despachos
             SET fiscalia_id = :fiscalia_id, codigo = :codigo, nombre = :nombre
             WHERE id = :id'
        );

        return $stmt->execute([
            ':fiscalia_id' => $data['fiscalia_id'],
            ':codigo' => $data['codigo'],
            ':nombre' => $data['nombre'],
            ':id' => $id,
        ]);
    }

    public function setDespachoEstado(int $id, int $estado): bool
    {
        $stmt = $this->db->prepare('UPDATE despachos SET estado = :estado WHERE id = :id');
        return $stmt->execute([':estado' => $estado, ':id' => $id]);
    }

    public function despachos(?int $fiscaliaId = null): array
    {
        $params = [];
        $sql = 'SELECT d.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre
                FROM despachos d
                INNER JOIN fiscalias f ON f.id = d.fiscalia_id';

        if ($fiscaliaId !== null) {
            $sql .= ' WHERE d.fiscalia_id = :fiscalia_id';
            $params[':fiscalia_id'] = $fiscaliaId;
        }

        $sql .= ' ORDER BY f.nombre ASC, d.nombre ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findDespacho(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT d.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre
             FROM despachos d
             INNER JOIN fiscalias f ON f.id = d.fiscalia_id
             WHERE d.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findDespachoByCodigo(int $fiscaliaId, string $codigo, ?int $excludeId = null): ?array
    {
        $sql = 'SELECT * FROM despachos WHERE fiscalia_id = :fiscalia_id AND codigo = :codigo';
        $params = [':fiscalia_id' => $fiscaliaId, ':codigo' => $codigo];

        if ($excludeId !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function despachoBelongsToFiscalia(int $despachoId, int $fiscaliaId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM despachos
             WHERE id = :despacho_id AND fiscalia_id = :fiscalia_id AND estado = 1'
        );
        $stmt->execute([':despacho_id' => $despachoId, ':fiscalia_id' => $fiscaliaId]);

        return (int)$stmt->fetchColumn() > 0;
    }
}
