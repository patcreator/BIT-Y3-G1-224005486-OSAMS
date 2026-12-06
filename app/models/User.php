<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

/**
 * User Model (`users` + `password_resets` + Operational DB stats)
 * Never returns `password_hash` in safe/listing queries unless explicitly verifying login.
 */
class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';

    private string $safeColumns = 'user_id, full_name, username, email, phone, role, status, last_login_at, created_at, updated_at';

    public function findByIdSafe(int $userId): ?array
    {
        $stmt = $this->db->prepare("SELECT {$this->safeColumns} FROM users WHERE user_id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findForAuth(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT user_id, full_name, username, email, phone, password_hash, role, status, last_login_at, created_at
             FROM users
             WHERE username = :id1 OR email = :id2
             LIMIT 1"
        );
        $stmt->execute(['id1' => $identifier, 'id2' => $identifier]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function verifyCurrentPassword(int $userId, string $plainPassword): bool
    {
        $stmt = $this->db->prepare("SELECT password_hash FROM users WHERE user_id = :id LIMIT 1");
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }
        return password_verify($plainPassword, (string) $row['password_hash']);
    }

    public function usernameExists(string $username, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $this->db->prepare("SELECT 1 FROM users WHERE username = :u AND user_id != :id LIMIT 1");
            $stmt->execute(['u' => $username, 'id' => $excludeUserId]);
        } else {
            $stmt = $this->db->prepare("SELECT 1 FROM users WHERE username = :u LIMIT 1");
            $stmt->execute(['u' => $username]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        if ($excludeUserId !== null) {
            $stmt = $this->db->prepare("SELECT 1 FROM users WHERE email = :e AND user_id != :id LIMIT 1");
            $stmt->execute(['e' => $email, 'id' => $excludeUserId]);
        } else {
            $stmt = $this->db->prepare("SELECT 1 FROM users WHERE email = :e LIMIT 1");
            $stmt->execute(['e' => $email]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO users (full_name, username, email, phone, password_hash, role, status)
             VALUES (:full_name, :username, :email, :phone, :password_hash, :role, :status)"
        );
        $stmt->execute([
            'full_name'     => $data['full_name'],
            'username'      => $data['username'],
            'email'         => strtolower($data['email']),
            'phone'         => $data['phone'] ?? null,
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => $data['role'],
            'status'        => $data['status'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateAccount(int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET full_name = :full_name,
                 username  = :username,
                 email     = :email,
                 phone     = :phone,
                 role      = :role,
                 status    = :status
             WHERE user_id = :user_id"
        );
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'username'  => $data['username'],
            'email'     => strtolower($data['email']),
            'phone'     => $data['phone'] ?? null,
            'role'      => $data['role'],
            'status'    => $data['status'],
            'user_id'   => $userId,
        ]);
    }

    public function updateProfileFields(int $userId, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET full_name = :full_name,
                 username  = :username,
                 email     = :email,
                 phone     = :phone
             WHERE user_id = :user_id"
        );
        return $stmt->execute([
            'full_name' => $data['full_name'],
            'username'  => $data['username'],
            'email'     => strtolower($data['email']),
            'phone'     => $data['phone'] ?? null,
            'user_id'   => $userId,
        ]);
    }

    public function updateStatus(int $userId, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET status = :status WHERE user_id = :id");
        return $stmt->execute(['status' => $status, 'id' => $userId]);
    }

    public function updateRole(int $userId, string $role): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET role = :role WHERE user_id = :id");
        return $stmt->execute(['role' => $role, 'id' => $userId]);
    }

    public function updatePassword(int $userId, string $plainPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET password_hash = :hash WHERE user_id = :id");
        return $stmt->execute([
            'hash' => password_hash($plainPassword, PASSWORD_DEFAULT),
            'id'   => $userId,
        ]);
    }

    public function touchLastLogin(int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE users SET last_login_at = NOW() WHERE user_id = :id");
        $stmt->execute(['id' => $userId]);
    }

    public function countActiveAdmins(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'");
        return (int) $stmt->fetchColumn();
    }

    public function countAllAdmins(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        return (int) $stmt->fetchColumn();
    }

    public function paginateUsers(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = "(u.full_name LIKE :q1 OR u.username LIKE :q2 OR u.email LIKE :q3 OR u.phone LIKE :q4)";
            $like = '%' . trim((string) $filters['q']) . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
        }
        if (!empty($filters['role'])) {
            $where[] = "u.role = :role";
            $params['role'] = $filters['role'];
        }
        if (!empty($filters['status'])) {
            $where[] = "u.status = :status";
            $params['status'] = $filters['status'];
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM users u {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $meta = $this->paginateMeta($total, $page, $perPage);

        $sql = "SELECT u.user_id, u.full_name, u.username, u.email, u.phone, u.role, u.status,
                       u.last_login_at, u.created_at, u.updated_at,
                       a.alumni_id, s.staff_id
                FROM users u
                LEFT JOIN alumni a ON a.user_id = u.user_id
                LEFT JOIN staff s ON s.user_id = u.user_id
                {$whereSql}
                ORDER BY u.created_at DESC, u.user_id DESC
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

    public function getUnlinkedAlumniUsers(): array
    {
        $stmt = $this->db->query(
            "SELECT u.user_id, u.full_name, u.username, u.email
             FROM users u
             LEFT JOIN alumni a ON a.user_id = u.user_id
             WHERE u.role = 'alumni' AND a.alumni_id IS NULL
             ORDER BY u.full_name ASC"
        );
        return $stmt->fetchAll();
    }

    public function getAllUsersSimple(): array
    {
        $stmt = $this->db->query("SELECT user_id, full_name, username, role FROM users ORDER BY full_name ASC");
        return $stmt->fetchAll();
    }

    public function deleteUserSafely(int $userId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE user_id = :id");
        return $stmt->execute(['id' => $userId]);
    }

    public function getSummaryCounts(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total_users,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_accounts,
                SUM(CASE WHEN status = 'suspended' THEN 1 ELSE 0 END) AS suspended_accounts,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_accounts,
                SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) AS admin_accounts
             FROM users"
        );
        $row = $stmt->fetch() ?: [];
        return [
            'total_users'        => (int) ($row['total_users'] ?? 0),
            'active_accounts'    => (int) ($row['active_accounts'] ?? 0),
            'suspended_accounts' => (int) ($row['suspended_accounts'] ?? 0),
            'pending_accounts'   => (int) ($row['pending_accounts'] ?? 0),
            'admin_accounts'     => (int) ($row['admin_accounts'] ?? 0),
        ];
    }

    /* ----------------------------------------------------------------------
     * Password Reset Token Management (`password_resets`)
     * -------------------------------------------------------------------- */

    public function findSafeByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT {$this->safeColumns} FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function createPasswordResetToken(int $userId, int $expiryMinutes = 60, ?int $initiatedBy = null): string
    {
        // Invalidate previous unused tokens for this user
        $inv = $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE user_id = :uid AND used_at IS NULL");
        $inv->execute(['uid' => $userId]);

        $plainToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $plainToken);
        $expiresAt = date('Y-m-d H:i:s', time() + ($expiryMinutes * 60));

        $stmt = $this->db->prepare(
            "INSERT INTO password_resets (user_id, token_hash, expires_at, initiated_by)
             VALUES (:user_id, :token_hash, :expires_at, :initiated_by)"
        );
        $stmt->execute([
            'user_id'      => $userId,
            'token_hash'   => $tokenHash,
            'expires_at'   => $expiresAt,
            'initiated_by' => $initiatedBy,
        ]);

        return $plainToken;
    }

    public function findValidResetToken(string $plainToken): ?array
    {
        $hash = hash('sha256', trim($plainToken));
        $stmt = $this->db->prepare(
            "SELECT pr.*, u.full_name, u.username, u.email, u.status
             FROM password_resets pr
             INNER JOIN users u ON u.user_id = pr.user_id
             WHERE pr.token_hash = :hash
               AND pr.used_at IS NULL
               AND pr.expires_at > NOW()
             LIMIT 1"
        );
        $stmt->execute(['hash' => $hash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markResetTokenUsed(int $resetId): void
    {
        $stmt = $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE reset_id = :id");
        $stmt->execute(['id' => $resetId]);
    }

    /* ----------------------------------------------------------------------
     * Database Operational Information (Admin System Settings / Diagnostics)
     * -------------------------------------------------------------------- */
    public function getDatabaseOperationalInfo(): array
    {
        $versionStmt = $this->db->query("SELECT VERSION() AS db_version, DATABASE() AS db_name");
        $meta = $versionStmt->fetch() ?: ['db_version' => 'Unknown', 'db_name' => 'Unknown'];

        $tablesStmt = $this->db->query("SHOW TABLE STATUS");
        $tables = [];
        $totalBytes = 0;

        foreach ($tablesStmt->fetchAll() as $t) {
            $size = (int) ($t['Data_length'] ?? 0) + (int) ($t['Index_length'] ?? 0);
            $totalBytes += $size;
            $tables[] = [
                'name'       => $t['Name'],
                'engine'     => $t['Engine'],
                'rows'       => (int) ($t['Rows'] ?? 0),
                'size_kb'    => round($size / 1024, 2),
                'collation'  => $t['Collation'] ?? '',
                'updated_at' => $t['Update_time'] ?? null,
            ];
        }

        return [
            'db_version'    => $meta['db_version'],
            'db_name'       => $meta['db_name'],
            'php_version'   => PHP_VERSION,
            'pdo_driver'    => $this->db->getAttribute(\PDO::ATTR_DRIVER_NAME),
            'total_size_kb' => round($totalBytes / 1024, 2),
            'tables'        => $tables,
        ];
    }
}
