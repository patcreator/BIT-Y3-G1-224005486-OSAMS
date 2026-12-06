<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * LoginHistory Model (`login_history`)
 * Tracks successful & failed logins and powers login rate-limiting.
 */
class LoginHistory extends Model
{
    protected string $table = 'login_history';
    protected string $primaryKey = 'history_id';

    public function record(
        ?int $userId,
        string $identifierAttempted,
        string $status,
        ?string $failureReason = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO login_history (user_id, identifier_attempted, status, failure_reason, ip_address, user_agent)
             VALUES (:user_id, :identifier_attempted, :status, :failure_reason, :ip_address, :user_agent)"
        );
        $stmt->execute([
            'user_id'              => $userId,
            'identifier_attempted' => substr(trim($identifierAttempted), 0, 150),
            'status'               => $status,
            'failure_reason'       => $failureReason,
            'ip_address'           => $ipAddress,
            'user_agent'           => $userAgent,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function countRecentFailedAttempts(string $ipAddress, string $identifier, int $minutes = 15): int
    {
        $cutoff = date('Y-m-d H:i:s', time() - ($minutes * 60));
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM login_history
             WHERE status = 'failed'
               AND created_at >= :cutoff
               AND (ip_address = :ip OR identifier_attempted = :ident)"
        );
        $stmt->execute([
            'cutoff' => $cutoff,
            'ip'     => $ipAddress,
            'ident'  => $identifier,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public function countFailedLast24Hours(): int
    {
        $cutoff = date('Y-m-d H:i:s', time() - 86400);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM login_history WHERE status = 'failed' AND created_at >= :cutoff");
        $stmt->execute(['cutoff' => $cutoff]);
        return (int) $stmt->fetchColumn();
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 15): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(h.identifier_attempted LIKE :q1 OR h.ip_address LIKE :q2 OR u.full_name LIKE :q3 OR h.failure_reason LIKE :q4)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }
        if (!empty($filters['user_id'])) {
            $where[] = "h.user_id = :user_id";
            $params['user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['status'])) {
            $where[] = "h.status = :status";
            $params['status'] = $filters['status'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = "DATE(h.created_at) >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = "DATE(h.created_at) <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM login_history h LEFT JOIN users u ON u.user_id = h.user_id {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT h.*, u.full_name, u.username, u.role
                FROM login_history h
                LEFT JOIN users u ON u.user_id = h.user_id
                {$whereSql}
                ORDER BY h.created_at DESC, h.history_id DESC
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
}
