<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * Staff Model (`staff` supporting entity)
 */
class Staff extends Model
{
    protected string $table = 'staff';
    protected string $primaryKey = 'staff_id';

    public function findDetailed(int $staffId): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT s.*,
                    u.username,
                    u.status AS user_status,
                    u.last_login_at
             FROM staff s
             LEFT JOIN users u ON u.user_id = s.user_id
             WHERE s.staff_id = :id
             LIMIT 1"
        );
        $stmt->execute(['id' => $staffId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM staff WHERE user_id = :uid LIMIT 1");
        $stmt->execute(['uid' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeStaffId = null): bool
    {
        if ($excludeStaffId !== null) {
            $stmt = $this->db->prepare("SELECT 1 FROM staff WHERE email = :e AND staff_id != :id LIMIT 1");
            $stmt->execute(['e' => strtolower(trim($email)), 'id' => $excludeStaffId]);
        } else {
            $stmt = $this->db->prepare("SELECT 1 FROM staff WHERE email = :e LIMIT 1");
            $stmt->execute(['e' => strtolower(trim($email))]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO staff (user_id, full_name, department, position, phone, email, status)
             VALUES (:user_id, :full_name, :department, :position, :phone, :email, :status)"
        );
        $stmt->execute([
            'user_id'    => $data['user_id'] ?? null,
            'full_name'  => $data['full_name'],
            'department' => $data['department'],
            'position'   => $data['position'],
            'phone'      => $data['phone'] ?? null,
            'email'      => strtolower(trim($data['email'])),
            'status'     => $data['status'] ?? 'pending',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $staffId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE staff
             SET full_name  = :full_name,
                 department = :department,
                 position   = :position,
                 phone      = :phone,
                 email      = :email,
                 status     = :status
             WHERE staff_id = :staff_id"
        );
        return $stmt->execute([
            'full_name'  => $data['full_name'],
            'department' => $data['department'],
            'position'   => $data['position'],
            'phone'      => $data['phone'] ?? null,
            'email'      => strtolower(trim($data['email'])),
            'status'     => $data['status'],
            'staff_id'   => $staffId,
        ]);
    }

    public function updateSelfProfile(int $staffId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE staff
             SET full_name  = :full_name,
                 department = :department,
                 position   = :position,
                 phone      = :phone,
                 email      = :email
             WHERE staff_id = :staff_id"
        );
        return $stmt->execute([
            'full_name'  => $data['full_name'],
            'department' => $data['department'],
            'position'   => $data['position'],
            'phone'      => $data['phone'] ?? null,
            'email'      => strtolower(trim($data['email'])),
            'staff_id'   => $staffId,
        ]);
    }

    public function updateStatus(int $staffId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE staff SET status = :status WHERE staff_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $staffId]);
    }

    public function updateStatusByUserId(int $userId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE staff SET status = :status WHERE user_id = :uid");
        return $stmt->execute(['status' => $status, 'uid' => $userId]);
    }

    public function delete(int $staffId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM staff WHERE staff_id = :id");
        return $stmt->execute(['id' => $staffId]);
    }

    public function paginate(array $filters, int $page = 1, int $perPage = 10): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(s.full_name LIKE :q1 OR s.email LIKE :q2 OR s.department LIKE :q3 OR s.position LIKE :q4 OR u.username LIKE :q5)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
        }
        if (!empty($filters['department'])) {
            $where[] = "s.department = :dept";
            $params['dept'] = $filters['department'];
        }
        if (!empty($filters['status'])) {
            $where[] = "s.status = :status";
            $params['status'] = $filters['status'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM staff s LEFT JOIN users u ON u.user_id = s.user_id {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT s.*,
                       u.username,
                       u.status AS user_status,
                       u.last_login_at,
                       GROUP_CONCAT(up.permission_key ORDER BY up.permission_key SEPARATOR ',') AS permission_list
                FROM staff s
                LEFT JOIN users u ON u.user_id = s.user_id
                LEFT JOIN user_permissions up ON up.user_id = s.user_id
                {$whereSql}
                GROUP BY s.staff_id
                ORDER BY FIELD(s.status, 'pending', 'active', 'suspended', 'rejected'), s.created_at DESC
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

    public function getDistinctDepartments(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT department FROM staff ORDER BY department ASC");
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getSummaryCounts(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total_staff,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_staff,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_staff
             FROM staff"
        );
        $row = $stmt->fetch() ?: [];
        return [
            'total_staff'   => (int) ($row['total_staff'] ?? 0),
            'pending_staff' => (int) ($row['pending_staff'] ?? 0),
            'active_staff'  => (int) ($row['active_staff'] ?? 0),
        ];
    }

    public function getReportByDepartment(): array
    {
        $stmt = $this->db->query(
            "SELECT department,
                    COUNT(*) AS staff_count,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_count,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
                    SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) AS suspended_count
             FROM staff
             GROUP BY department
             ORDER BY staff_count DESC, department ASC"
        );
        return $stmt->fetchAll();
    }
}
