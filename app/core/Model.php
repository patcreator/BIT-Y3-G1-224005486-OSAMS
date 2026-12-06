<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Base Model Class
 * All SQL queries reside inside Model subclasses using PDO prepared statements.
 */
abstract class Model
{
    protected PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getDb(): PDO
    {
        return $this->db;
    }

    public function beginTransaction(): void
    {
        if (!$this->db->inTransaction()) {
            $this->db->beginTransaction();
        }
    }

    public function commit(): void
    {
        if ($this->db->inTransaction()) {
            $this->db->commit();
        }
    }

    public function rollBack(): void
    {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Helper to build paginated query metadata.
     */
    protected function paginateMeta(int $total, int $page, int $perPage): array
    {
        $totalPages = max(1, (int) ceil($total / max(1, $perPage)));
        $currentPage = max(1, min($page, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        return [
            'total'       => $total,
            'page'        => $currentPage,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
            'offset'      => $offset,
        ];
    }
}
