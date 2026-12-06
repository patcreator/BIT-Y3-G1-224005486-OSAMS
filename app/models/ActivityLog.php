<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * ActivityLog Model (`activity_logs` — Strictly Append-Only Audit Trail)
 * Note: Intentionally exposes NO update() or delete() methods.
 */
class ActivityLog extends Model
{
    protected string $table = 'activity_logs';
    protected string $primaryKey = 'log_id';

    public function record(
        ?int $userId,
        string $action,
        string $module,
        string $description,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO activity_logs (user_id, action, module, description, ip_address, user_agent)
             VALUES (:user_id, :action, :module, :description, :ip_address, :user_agent)"
        );
        $stmt->execute([
            'user_id'     => $userId,
            'action'      => strtoupper(trim($action)),
            'module'      => trim($module),
            'description' => trim($description),
            'ip_address'  => $ipAddress,
            'user_agent'  => $userAgent,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findDetailed(int $logId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT l.*, u.full_name, u.username, u.role
             FROM activity_logs l
             LEFT JOIN users u ON u.user_id = l.user_id
             WHERE l.log_id = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $logId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 15): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(l.description LIKE :q1 OR l.action LIKE :q2 OR l.module LIKE :q3 OR u.full_name LIKE :q4 OR l.ip_address LIKE :q5)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
        }
        if (!empty($filters['user_id'])) {
            $where[] = "l.user_id = :user_id";
            $params['user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['module'])) {
            $where[] = "l.module = :module";
            $params['module'] = $filters['module'];
        }
        if (!empty($filters['action'])) {
            $where[] = "l.action = :action";
            $params['action'] = $filters['action'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = "DATE(l.created_at) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = "DATE(l.created_at) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }
        // Staff with `view_activity_logs` only see non-Settings/non-Admin-Role operational logs
        if (!empty($filters['staff_scoped'])) {
            $where[] = "l.module IN ('Alumni', 'Events', 'Donations', 'Auth')";
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM activity_logs l LEFT JOIN users u ON u.user_id = l.user_id {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT l.*, u.full_name, u.username, u.role
                FROM activity_logs l
                LEFT JOIN users u ON u.user_id = l.user_id
                {$whereSql}
                ORDER BY l.created_at DESC, l.log_id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $meta['per_page'], \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $meta['offset'], \PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items' => $stmt->fetchAll(),
            'meta'  => $meta,
        ];
    }

    public function getRecent(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT l.*, u.full_name, u.username, u.role
             FROM activity_logs l
             LEFT JOIN users u ON u.user_id = l.user_id
             ORDER BY l.created_at DESC, l.log_id DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDistinctModules(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT module FROM activity_logs ORDER BY module ASC");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getDistinctActions(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT action FROM activity_logs ORDER BY action ASC");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }
}
